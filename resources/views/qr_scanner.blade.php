<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Random QR Code Generator</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar dengan Gradasi */
        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Card Modern dengan Efek Bayangan */
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            background: white;
        }
        
        /* Efek saat mouse diarahkan ke card */
        .card-custom:hover {
            transform: translateY(-5px);
        }

        /* Frame Kamera */
        #reader {
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            border: 3px solid #eee;
        }

        /* Tombol Gradasi */
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(45deg, #764ba2, #667eea);
            color: white;
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
            transform: scale(1.02);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-custom mb-5">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold">
                🚀 QR Access System
            </span>
            <span class="badge bg-white text-dark rounded-pill"></span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-5 mb-4">
                <div class="card card-custom h-100 p-4">
                    <div class="text-center mb-3">
                        <h4 class="fw-bold text-dark">1. Buat Tiket</h4>
                        <p class="text-muted small">Generate QR Code unik untuk testing.</p>
                    </div>
                    
                    <form action="{{ route('qr.generate') }}" method="POST" class="d-grid gap-2 mb-4">
                        @csrf
                        <button type="submit" class="btn btn-gradient">
                            ⚡ Generate QR Code Random
                        </button>
                    </form>

                    @if(session('generated_qr'))
                        <div class="text-center bg-light p-3 rounded border border-dashed">
                            <p class="mb-2 fw-bold text-secondary">Scan Kode Ini:</p>
                            <div class="bg-white p-2 d-inline-block rounded shadow-sm">
                                {!! session('generated_qr') !!}
                            </div>
                            <p class="text-muted mt-2 small fst-italic">
                                (Foto kode ini dengan HP, lalu scan di sebelah kanan)
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-7 mb-4">
                <div class="card card-custom h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold m-0 text-dark">2. Scan Validasi</h4>
                        <span id="scan-status" class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                            Kamera Aktif
                        </span>
                    </div>

                    <div class="bg-dark rounded p-1 mb-3 position-relative">
                        <div id="reader"></div>
                    </div>

                    <div id="result-container">
                        <div id="scan-result" class="alert alert-secondary text-center shadow-sm" role="alert">
                            <strong>Menunggu Scan...</strong><br>
                            Silakan arahkan kode QR ke kamera.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        // Setup Variable
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const resultDiv = document.getElementById('scan-result');
        const statusBadge = document.getElementById('scan-status');
        let isScanning = true;

        // Fungsi Sukses Scan
        function onScanSuccess(decodedText, decodedResult) {
            if (!isScanning) return; 
            isScanning = false; 

            
            resultDiv.className = "alert alert-warning text-center shadow-sm";
            resultDiv.innerHTML = `
                <div class="spinner-border spinner-border-sm text-dark" role="status"></div>
                <strong> Sedang Memeriksa Database...</strong>
            `;

            
            fetch("{{ route('api.validate') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ code: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    
                    resultDiv.className = "alert alert-success text-center shadow fw-bold";
                    
                    let timeLeft = 30; 
                    const timer = setInterval(() => {
                        
                        resultDiv.innerHTML = `
                            <h4>✅ AKSES DITERIMA</h4>
                            <div class="display-4 fw-bold">${timeLeft}</div>
                            <small>Detik tersisa sebelum pintu tertutup</small>
                        `;
                        timeLeft--;

                        if (timeLeft < 0) {
                            clearInterval(timer);
                            
                            resultDiv.className = "alert alert-warning text-center shadow-sm text-dark";
                            resultDiv.innerHTML = `
                                <strong>⛔ WAKTU HABIS!</strong><br>
                                Sesi akses telah berakhir.<br>
                                <small>Menyiapkan kamera kembali...</small>
                            `;
                            
                            setTimeout(() => { 
                                isScanning = true; 
                                resultDiv.className = "alert alert-secondary text-center shadow-sm";
                                resultDiv.innerHTML = "<strong>Menunggu Scan...</strong>";
                            }, 2000);
                        }
                    }, 1000);

                } else {
                    resultDiv.className = "alert alert-danger text-center shadow fw-bold";
                    resultDiv.innerHTML = `
                        <h4>❌ AKSES DITOLAK</h4>
                        <p class="mb-0">${data.message}</p>
                    `;
                    
                    setTimeout(() => { 
                        isScanning = true; 
                        resultDiv.className = "alert alert-secondary text-center shadow-sm";
                        resultDiv.innerHTML = "<strong>Menunggu Scan...</strong>";
                    }, 2500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.className = "alert alert-danger text-center";
                resultDiv.innerHTML = "Terjadi kesalahan sistem / Koneksi.";
                isScanning = true;
            });
        }

        function onScanFailure(error) {}

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: {width: 250, height: 250} },
            false
        );
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    </script>

</body>
</html>