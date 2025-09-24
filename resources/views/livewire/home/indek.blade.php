<style>
    .parent {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        grid-template-rows: repeat(12, 1fr);
        gap: 8px;
    }

    .div1 {
        grid-column: span 8 / span 8;
        grid-row: span 4 / span 4;
    }

    .div2 {
        grid-column: span 2 / span 2;
        grid-row: span 4 / span 4;
        grid-row-start: 5;
    }

    .div3 {
        grid-column: span 2 / span 2;
        grid-row: span 4 / span 4;
        grid-column-start: 3;
        grid-row-start: 5;
    }

    .div4 {
        grid-column: span 2 / span 2;
        grid-row: span 4 / span 4;
        grid-column-start: 5;
        grid-row-start: 5;
    }

    .div5 {
        grid-column: span 2 / span 2;
        grid-row: span 4 / span 4;
        grid-column-start: 7;
        grid-row-start: 5;
    }

    .div7 {
        grid-column: span 4 / span 4;
        grid-row: span 4 / span 4;
        grid-row-start: 9;
    }

    .div8 {
        grid-column: span 4 / span 4;
        grid-row: span 4 / span 4;
        grid-column-start: 5;
        grid-row-start: 9;
    }

    /* margin top untuk card 1-4 */
    .card-1,
    .card-2,
    .card-3,
    .card-4 {
        margin-top: 20px;
    }
</style>
</head>

<body>
    <div class="parent">
        <div class="div1" style="
    background: url('{{ asset('image/motor.jpeg') }}') no-repeat center center/cover; 
    color: white; 
    padding: 40px; 
    border-radius: 12px; 
    text-shadow: 1px 1px 4px rgba(0,0,0,0.7); 
    display: flex; 
    flex-direction: column; 
    justify-content: center; 
    align-items: flex-start; 
    min-height: 400px;">
            <h1 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 16px;">
                Sewa Motor Mudah & Terjangkau 🚀
            </h1>
            <p style="font-size: 1.2rem; margin-bottom: 24px; max-width: 500px;">
                Nikmati perjalanan nyaman dengan motor terbaru, harga ramah, dan layanan terpercaya.
            </p>
            <div style="display: flex; gap: 12px;">
                <a href="/register"
                    style="background: #facc15; padding: 12px 24px; border-radius: 8px; color: black; font-weight: bold; text-decoration: none;">Pesan
                    Sekarang</a>
                <a href="/produk"
                    style="border: 2px solid white; padding: 12px 24px; border-radius: 8px; color: white; text-decoration: none;">Lihat
                    Harga</a>
            </div>
        </div>

        <div class="div2 card-1" id="card-1">
            <div class="card bg-base-100 w-80 shadow-sm">
                <figure>
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" alt="Shoes" />
                </figure>
                <div class="card-body">
                    <h2 class="card-title">Card Title</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="card-actions justify-end">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="div3 card-2" id="card-2">
            <div class="card bg-base-100 w-80 shadow-sm">
                <figure>
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" alt="Shoes" />
                </figure>
                <div class="card-body">
                    <h2 class="card-title">Card Title</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="card-actions justify-end">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="div4 card-3" id="card-3">
            <div class="card bg-base-100 w-80 shadow-sm">
                <figure>
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" alt="Shoes" />
                </figure>
                <div class="card-body">
                    <h2 class="card-title">Card Title</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="card-actions justify-end">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="div5 card-4" id="card-4">
            <div class="card bg-base-100 w-80 shadow-sm">
                <figure>
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" alt="Shoes" />
                </figure>
                <div class="card-body">
                    <h2 class="card-title">Card Title</h2>
                    <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                    <div class="card-actions justify-end">
                        <button class="btn btn-primary">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="div7 bg-yellow-50 p-8 rounded-xl shadow-md flex flex-col justify-center">
            <h2 class="text-2xl font-bold mb-4">Tentang Kami 🏍️</h2>
            <p class="mb-4 text-gray-700">
                <strong>MotorRento</strong> hadir untuk memudahkan perjalanan Anda! Kami menyediakan layanan rental
                motor yang
                cepat, aman, dan terjangkau untuk semua kebutuhan, baik harian maupun mingguan.
            </p>
            <p class="mb-4 text-gray-700">
                Dengan armada motor terbaru dan layanan pelanggan yang ramah, kami berkomitmen memberikan pengalaman
                berkendara
                yang nyaman dan bebas repot. Mulai dari motor matic hingga sport, kami pastikan selalu dalam kondisi
                prima.
            </p>
            <p class="text-gray-700">
                Bergabunglah dengan ribuan pelanggan puas yang sudah menikmati kemudahan sewa motor bersama kami!
            </p>
        </div>

        <div class="div8 bg-gray-50 p-8 rounded-xl shadow-md flex flex-col justify-center">
            <h2 class="text-2xl font-bold mb-4">Kebijakan Privasi 🔒</h2>
            <p class="mb-4 text-gray-700">
                Kami menghargai privasi Anda. Setiap data pribadi yang Anda berikan kepada <strong>MotorRento</strong>
                akan kami
                gunakan hanya untuk kepentingan layanan rental, termasuk verifikasi pemesanan, pengiriman informasi
                penting, dan
                layanan pelanggan.
            </p>
            <p class="mb-4 text-gray-700">
                Data Anda tidak akan dijual atau dibagikan ke pihak ketiga tanpa izin, kecuali jika diwajibkan oleh
                hukum. Kami
                juga menerapkan standar keamanan yang ketat untuk melindungi informasi pribadi Anda.
            </p>
            <p class="text-gray-700">
                Dengan menggunakan layanan kami, Anda menyetujui pengumpulan dan penggunaan data sesuai kebijakan ini.
            </p>
        </div>

    </div>