<#
 CargoTrace REST API - tes otomatis dari terminal VS Code (PowerShell)

 Cara pakai (dari folder proyek CargoTrace, server `php artisan serve` harus sudah jalan):
     powershell -ExecutionPolicy Bypass -File .\scripts\test-api.ps1
 Opsi:
     -BaseUrl  http://127.0.0.1:8000/api     (default)
     -Password <CARGOTRACE_DEMO_PASSWORD>    (default: dibaca otomatis dari file .env)
#>
param(
    [string]$BaseUrl = "http://127.0.0.1:8000/api",
    [string]$Password = ""
)

$ErrorActionPreference = "Stop"

# ---------- password demo: ambil dari .env bila tidak diberikan ----------
if (-not $Password) {
    $envFile = Join-Path (Split-Path $PSScriptRoot -Parent) ".env"
    if (-not (Test-Path $envFile)) { $envFile = Join-Path (Get-Location) ".env" }
    if (Test-Path $envFile) {
        $line = Get-Content $envFile | Where-Object { $_ -match '^CARGOTRACE_DEMO_PASSWORD=' } | Select-Object -First 1
        if ($line) { $Password = ($line -replace '^CARGOTRACE_DEMO_PASSWORD=', '').Trim().Trim('"').Trim("'") }
    }
}
if (-not $Password) { Write-Host "Password demo tidak ditemukan. Jalankan dengan -Password '...'" -ForegroundColor Red; exit 1 }

# ---------- helper ----------
$script:pass = 0; $script:fail = 0

function Call($Method, $Path, $Body = $null, $Token = $null) {
    $headers = @{ "Accept" = "application/json" }
    if ($Token) { $headers["Authorization"] = "Bearer $Token" }
    $req = @{ Uri = "$BaseUrl$Path"; Method = $Method; Headers = $headers; UseBasicParsing = $true }
    if ($null -ne $Body) {
        $req["Body"] = ($Body | ConvertTo-Json -Depth 6)
        $req["ContentType"] = "application/json"
    }
    try {
        $r = Invoke-WebRequest @req
        $code = [int]$r.StatusCode; $text = $r.Content
    } catch {
        $resp = $_.Exception.Response
        if ($null -eq $resp) { throw "Tidak bisa terhubung ke $BaseUrl. Pastikan 'php artisan serve' sedang berjalan.`n$($_.Exception.Message)" }
        $code = [int]$resp.StatusCode
        $text = $_.ErrorDetails.Message
        if (-not $text) {
            try { $text = (New-Object System.IO.StreamReader($resp.GetResponseStream())).ReadToEnd() } catch { $text = "" }
        }
    }
    $json = $null
    try { if ($text) { $json = $text | ConvertFrom-Json } } catch { }
    return [pscustomobject]@{ Code = $code; Json = $json; Raw = $text }
}

function Check($Name, $Res, [int[]]$Expected) {
    if ($Expected -contains $Res.Code) {
        $script:pass++
        Write-Host ("[PASS] {0,-62} -> HTTP {1}" -f $Name, $Res.Code) -ForegroundColor Green
    } else {
        $script:fail++
        Write-Host ("[FAIL] {0,-62} -> HTTP {1} (harapan: {2})" -f $Name, $Res.Code, ($Expected -join "/")) -ForegroundColor Red
        $snippet = "$($Res.Raw)"; if ($snippet.Length -gt 400) { $snippet = $snippet.Substring(0, 400) + "..." }
        Write-Host "       $snippet" -ForegroundColor DarkGray
    }
}

function Section($t) { Write-Host "`n=== $t ===" -ForegroundColor Cyan }

$stamp = Get-Date -Format "yyyyMMddHHmmss"
$day = (Get-Date).AddDays(1)   # event tracking dibuat 'besok' agar selalu setelah event 'created' (server memakai UTC)
function T($hours) { return $day.AddHours($hours).ToString("yyyy-MM-ddTHH:mm:ss") }

# ---------- 1. AUTH ----------
Section "1. Authentication"
Check "GET /user tanpa token (harus ditolak)" (Call GET "/user") 401
Check "POST /login password salah (harus ditolak)" (Call POST "/login" @{ email = "admin@cargotrace.test"; password = "salah-salah-salah" }) 401
Check "POST /login tanpa body (validasi)" (Call POST "/login" @{}) 422

$rAdmin = Call POST "/login" @{ email = "admin@cargotrace.test"; password = $Password }
Check "POST /login Administrator" $rAdmin 200
$rOp = Call POST "/login" @{ email = "operator@cargotrace.test"; password = $Password }
Check "POST /login Operator" $rOp 200
$rCust = Call POST "/login" @{ email = "customer@cargotrace.test"; password = $Password }
Check "POST /login Customer" $rCust 200
if ($rAdmin.Code -ne 200 -or $rOp.Code -ne 200 -or $rCust.Code -ne 200) {
    Write-Host "`nLogin gagal. Cek: sudah 'php artisan migrate --seed'? Password sama dengan CARGOTRACE_DEMO_PASSWORD saat seeding?" -ForegroundColor Yellow
    exit 1
}
$admin = $rAdmin.Json.access_token; $op = $rOp.Json.access_token; $cust = $rCust.Json.access_token
$custId = $rCust.Json.user.id

$r = Call GET "/user" $null $admin
Check "GET /user (Administrator)" $r 200
Write-Host "       login sebagai: $($r.Json.data.name) [$($r.Json.data.peran)]" -ForegroundColor DarkGray

$newEmail = "api.test.$stamp@example.com"
$rReg = Call POST "/register" @{ name = "API Tester $stamp"; email = $newEmail; password = "password123"; password_confirmation = "password123" }
if ($rReg.Code -eq 429) {
    Write-Host "       register kena batas 5x/menit. Menunggu 65 detik..." -ForegroundColor Yellow
    Start-Sleep -Seconds 65
    $rReg = Call POST "/register" @{ name = "API Tester $stamp"; email = $newEmail; password = "password123"; password_confirmation = "password123" }
}
Check "POST /register (customer baru)" $rReg 201
$foreignToken = $rReg.Json.access_token

# ---------- 2. DATA REFERENSI ----------
Section "2. Carriers & Locations"
$rCar = Call GET "/carriers" $null $op
Check "GET /carriers" $rCar 200
$rLoc = Call GET "/locations" $null $op
Check "GET /locations" $rLoc 200
$carrierId = $rCar.Json.data[0].id
$originId = $rLoc.Json.data[0].id
$destId = if ($rLoc.Json.data.Count -gt 1) { $rLoc.Json.data[1].id } else { $originId }
Write-Host "       carrier_id=$carrierId  lokasi_asal=$originId  lokasi_tujuan=$destId  customer_id=$custId" -ForegroundColor DarkGray

Check "POST /carriers sebagai Customer (harus 403)" (Call POST "/carriers" @{ nama_perusahaan = "X"; kode_perusahaan = "X$stamp" } $cust) 403
Check "POST /carriers sebagai Operator (harus 403, admin saja)" (Call POST "/carriers" @{ nama_perusahaan = "X"; kode_perusahaan = "X$stamp" } $op) 403
Check "POST /carriers sebagai Administrator" (Call POST "/carriers" @{ nama_perusahaan = "Test Carrier $stamp"; kode_perusahaan = "TC-$stamp"; email = "ops@example.com"; kota = "Jakarta"; negara = "Indonesia" } $admin) 201
Check "POST /locations sebagai Administrator" (Call POST "/locations" @{ nama_lokasi = "Test Hub $stamp"; jenis_lokasi = "WAREHOUSE"; kota = "Jakarta"; negara = "Indonesia"; latitude = -6.2088; longitude = 106.8456 } $admin) 201

# ---------- 3. SHIPMENT CRUD ----------
Section "3. Shipments (CRUD, filter, validasi, otorisasi)"
$resi = "CT-API-$stamp"
$shipBody = @{
    nomor_resi = $resi; nama_pengirim = "Sender Test"; telepon_pengirim = "+62210000001"; alamat_pengirim = "Jl. Merdeka 1"
    nama_penerima = "Receiver Test"; telepon_penerima = "+62210000002"; alamat_penerima = "Jl. Pelabuhan 2"
    kota_asal = "Jakarta"; negara_asal = "Indonesia"; kota_tujuan = "Singapore"; negara_tujuan = "Singapore"
    deskripsi_paket = "Shipment uji coba API"; berat = 3.5; jenis_layanan = "International Standard"; biaya_pengiriman = 150000
    customer_id = $custId; perusahaan_pengiriman_id = $carrierId; lokasi_asal_id = $originId; lokasi_tujuan_id = $destId
    delay_threshold_hours = 12
}
Check "POST /shipments sebagai Customer (harus 403)" (Call POST "/shipments" $shipBody $cust) 403
Check "POST /shipments payload kosong (harus 422)" (Call POST "/shipments" @{} $op) 422
$rShip = Call POST "/shipments" $shipBody $op
Check "POST /shipments sebagai Operator" $rShip 201
if ($rShip.Code -ne 201) { Write-Host "Shipment gagal dibuat, tes lanjutan dihentikan." -ForegroundColor Yellow; exit 1 }
$sid = $rShip.Json.data.id
Write-Host "       shipment baru: id=$sid resi=$resi status=$($rShip.Json.data.status)" -ForegroundColor DarkGray
Check "POST /shipments nomor_resi duplikat (harus 422)" (Call POST "/shipments" $shipBody $op) 422

$r = Call GET "/shipments?per_page=5&sort=created_at&direction=desc" $null $admin
Check "GET /shipments (pagination)" $r 200
$r = Call GET "/shipments?search=$resi" $null $op
Check "GET /shipments?search=<resi>" $r 200
if ($r.Json.data.Count -ne 1) { $script:fail++; Write-Host "[FAIL] search seharusnya menemukan tepat 1 shipment, dapat: $($r.Json.data.Count)" -ForegroundColor Red }
Check "GET /shipments?status=created" (Call GET "/shipments?status=created" $null $op) 200
Check "GET /shipments?delayed=1" (Call GET "/shipments?delayed=1" $null $op) 200

$r = Call GET "/shipments/$sid" $null $op
Check "GET /shipments/{id} (Operator)" $r 200
Check "GET /shipments/{id} (Customer pemilik)" (Call GET "/shipments/$sid" $null $cust) 200
Check "GET /shipments/{id} (customer lain -> 404)" (Call GET "/shipments/$sid" $null $foreignToken) 404
Check "GET /shipments/99999999 (tidak ada -> 404)" (Call GET "/shipments/99999999" $null $op) 404

$rList = Call GET "/shipments?per_page=100" $null $cust
$notMine = @($rList.Json.data | Where-Object { $_.customer_id -ne $custId }).Count
if ($rList.Code -eq 200 -and $notMine -eq 0) { $script:pass++; Write-Host ("[PASS] {0,-62} -> semua milik customer" -f "GET /shipments sebagai Customer hanya data miliknya") -ForegroundColor Green }
else { $script:fail++; Write-Host "[FAIL] Customer melihat shipment milik orang lain ($notMine)" -ForegroundColor Red }

Check "PATCH /shipments/{id} sebagai Customer (harus 403)" (Call PATCH "/shipments/$sid" @{ catatan = "hack" } $cust) 403
Check "PATCH /shipments/{id} sebagai Operator" (Call PATCH "/shipments/$sid" @{ delay_threshold_hours = 24; catatan = "Diperbarui lewat API" } $op) 200
Check "PUT /shipments/{id} sebagai Operator" (Call PUT "/shipments/$sid" @{ delay_threshold_hours = 18 } $op) 200
Check "PATCH /shipments/{id} threshold tidak valid (harus 422)" (Call PATCH "/shipments/$sid" @{ delay_threshold_hours = 0 } $op) 422

Check "POST /shipments/{id}/items" (Call POST "/shipments/$sid/items" @{ nama_barang = "Komponen elektronik"; deskripsi = "Item uji"; kuantitas = 2; berat = 1.25; volume = 0.01 } $op) 201
Check "POST /shipments/{id}/items kuantitas 0 (harus 422)" (Call POST "/shipments/$sid/items" @{ nama_barang = "X"; kuantitas = 0 } $op) 422
Check "GET /shipments/{id}/items" (Call GET "/shipments/$sid/items" $null $cust) 200

# ---------- 4. TRACKING ----------
Section "4. Tracking & status transition (created -> booked -> picked_up -> in_transit -> delivered)"
function Track($status, $hours, $token) {
    return Call POST "/shipments/$sid/tracking" @{ status = $status; lokasi = "Jakarta, Indonesia"; keterangan = "Event $status"; waktu_kejadian = (T $hours); latitude = -6.2088; longitude = 106.8456 } $token
}
Check "Tracking sebagai Customer (harus 403)" (Track "booked" 1 $cust) 403
Check "Tracking loncat created -> in_transit (harus 422)" (Track "in_transit" 1 $op) 422
Check "Tracking status tidak dikenal (harus 422)" (Track "terbang" 1 $op) 422
Check "Tracking created -> booked" (Track "booked" 1 $op) 201
Check "Tracking booked -> booked duplikat (harus 422)" (Track "booked" 2 $op) 422
Check "Tracking booked -> picked_up" (Track "picked_up" 2 $op) 201
Check "Tracking waktu mundur (harus 422)" (Track "in_transit" -5 $op) 422
Check "Tracking picked_up -> in_transit" (Track "in_transit" 3 $op) 201
Check "Tracking mundur in_transit -> booked (harus 422)" (Track "booked" 4 $op) 422
Check "Tracking in_transit -> delivered" (Track "delivered" 5 $op) 201
Check "Tracking delivered -> created (terminal, harus 422)" (Track "created" 6 $op) 422
$r = Call GET "/shipments/$sid/tracking" $null $cust
Check "GET /shipments/{id}/tracking (Customer pemilik)" $r 200
Write-Host "       jumlah event tracking: $(@($r.Json.data).Count) (1 created otomatis + 4 manual)" -ForegroundColor DarkGray
$r = Call GET "/shipments/$sid" $null $op
Write-Host "       status akhir shipment: $($r.Json.data.status)" -ForegroundColor DarkGray

# ---------- 5. EXCEPTIONS ----------
Section "5. Exceptions (OPEN -> INVESTIGATING -> RESOLVED)"
Check "POST exception sebagai Customer (harus 403)" (Call POST "/shipments/$sid/exceptions" @{ jenis = "WEATHER_DELAY"; severity = "LOW"; deskripsi = "x" } $cust) 403
Check "POST exception jenis tidak valid (harus 422)" (Call POST "/shipments/$sid/exceptions" @{ jenis = "ALIEN"; severity = "LOW"; deskripsi = "x" } $op) 422
$rEx = Call POST "/shipments/$sid/exceptions" @{ jenis = "WEATHER_DELAY"; severity = "MEDIUM"; deskripsi = "Cuaca buruk di pelabuhan asal" } $op
Check "POST /shipments/{id}/exceptions" $rEx 201
$exId = $rEx.Json.data.id
Check "GET /shipments/{id}/exceptions" (Call GET "/shipments/$sid/exceptions" $null $cust) 200
Check "PATCH exception OPEN -> RESOLVED loncat (harus 422)" (Call PATCH "/exceptions/$exId" @{ status = "RESOLVED" } $op) 422
Check "PATCH exception OPEN -> INVESTIGATING" (Call PATCH "/exceptions/$exId" @{ status = "INVESTIGATING" } $op) 200
Check "PATCH exception sebagai Customer (harus 403)" (Call PATCH "/exceptions/$exId" @{ status = "RESOLVED" } $cust) 403
Check "PATCH exception INVESTIGATING -> RESOLVED" (Call PATCH "/exceptions/$exId" @{ status = "RESOLVED" } $op) 200
Check "PATCH exception RESOLVED -> OPEN (harus 422)" (Call PATCH "/exceptions/$exId" @{ status = "OPEN" } $op) 422

# ---------- 6. LAIN-LAIN ----------
Section "6. Notifications, audit log, geocoding"
Check "GET /notifications (Customer)" (Call GET "/notifications" $null $cust) 200
Check "GET /audit-logs sebagai Operator (harus 403)" (Call GET "/audit-logs" $null $op) 403
Check "GET /audit-logs sebagai Administrator" (Call GET "/audit-logs" $null $admin) 200
Check "GET /geocode?q= kosong (harus 422)" (Call GET "/geocode" $null $op) 422
$r = Call GET "/geocode?q=Jakarta" $null $op
Check "GET /geocode?q=Jakarta (200 online / 503 bila layanan/internet mati)" $r 200, 503

# ---------- 7. DELETE & LOGOUT ----------
Section "7. Archive shipment & logout"
Check "DELETE /shipments/{id} sebagai Operator (harus 403)" (Call DELETE "/shipments/$sid" $null $op) 403
Check "DELETE /shipments/{id} sebagai Administrator (soft delete)" (Call DELETE "/shipments/$sid" $null $admin) 200
Check "GET /shipments/{id} setelah diarsipkan (harus 404)" (Call GET "/shipments/$sid" $null $admin) 404
Check "POST /logout" (Call POST "/logout" $null $admin) 200
Check "GET /user dengan token yang sudah dicabut (harus 401)" (Call GET "/user" $null $admin) 401
Call POST "/logout" $null $op | Out-Null; Call POST "/logout" $null $cust | Out-Null; Call POST "/logout" $null $foreignToken | Out-Null

# ---------- RINGKASAN ----------
Write-Host "`n==============================" -ForegroundColor Cyan
$color = if ($script:fail -eq 0) { "Green" } else { "Red" }
Write-Host ("HASIL: {0} lulus, {1} gagal" -f $script:pass, $script:fail) -ForegroundColor $color
if ($script:fail -gt 0) { exit 1 }

