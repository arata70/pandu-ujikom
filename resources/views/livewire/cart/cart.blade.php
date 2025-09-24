<div>

    <style>
        .container {
            padding: 24px;
        }

        h2 {
            text-align: center;
            margin-bottom: 24px;
        }

        .riwayat-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 16px;
        }

        .card {
            border: 1px solid #ccc;
            border-radius: 12px;
            padding: 16px;
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .card h3 {
            margin: 0 0 8px 0;
            font-size: 18px;
            font-weight: bold;
        }

        .card p {
            margin: 4px 0;
            font-size: 14px;
        }

        .status {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: bold;
            color: #fff;
            display: inline-block;
            margin-top: 8px;
        }

        .Lunas {
            background-color: #10b981;

        }

        .Pending {
            background-color: #f59e0b;

        }

        .Dibatalkan {
            background-color: #ef4444;

        }
    </style>

    <div class="container">
        <h2>Riwayat Pembelian</h2>

        <div class="riwayat-container">

            <div class="card">
                <h3>Yamaha R15 - 150 CC</h3>
                <p><strong>Lama Sewa:</strong> 2 hari</p>
                <p><strong>Total Harga:</strong> Rp 300.000</p>
                <p><strong>Metode Pembayaran:</strong> Tunai</p>
                <p><strong>Tanggal:</strong> 2025-09-24</p>
                <span class="status Lunas">Lunas</span>
            </div>

            <div class="card">
                <h3>Honda CBR - 250 CC</h3>
                <p><strong>Lama Sewa:</strong> 1 hari</p>
                <p><strong>Total Harga:</strong> Rp 200.000</p>
                <p><strong>Metode Pembayaran:</strong> QRIS</p>
                <p><strong>Tanggal:</strong> 2025-09-23</p>
                <span class="status Pending">Pending</span>
            </div>

            <div class="card">
                <h3>KTM Duke - 200 CC</h3>
                <p><strong>Lama Sewa:</strong> 3 hari</p>
                <p><strong>Total Harga:</strong> Rp 450.000</p>
                <p><strong>Metode Pembayaran:</strong> DANA</p>
                <p><strong>Tanggal:</strong> 2025-09-22</p>
                <span class="status Dibatalkan">Dibatalkan</span>
            </div>
        </div>
    </div>

</div>