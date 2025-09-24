<div>

    <style>
        .parent {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            grid-template-rows: repeat(8, 1fr);
            gap: 8px;
        }

        .div1 {
            grid-column: span 3 / span 3;
            grid-row: span 8 / span 8;
            grid-column-start: 5;
            grid-row-start: 1;
        }

        .box {
            display: grid;
            grid-template-columns: 1fr;
            grid-template-rows: auto;
            gap: 24px;
            margin-left: 140px;
            padding: 24px;
            border: 1px solid #ccc;
            border-radius: 12px;
            background-color: #fff;
            height: auto;
        }

        .jdl {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .info div {
            margin-bottom: 16px;
        }

        .info label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }

        input[type="number"],
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .readonly-field {
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 24px;
            border-radius: 12px;
            width: 400px;
            max-width: 90%;
        }

        .modal-content h3 {
            margin-bottom: 16px;
            text-align: center;
        }

        .payment-option {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 12px;
            cursor: pointer;
        }

        .payment-option:hover {
            background-color: #f0f0f0;
        }

        #tunai-input {
            display: none;
            margin-top: 12px;
        }

        /* Alert custom */
        .alert {
            display: flex;
            align-items: center;
            padding: 12px;
            background-color: #d1fae5;
            /* hijau */
            border: 1px solid #10b981;
            border-radius: 8px;
            color: #065f46;
            margin-bottom: 16px;
            gap: 8px;
            font-weight: 500;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 2000;
        }

        .alert svg {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
        }
    </style>

    <div class="parent">
        <div class="div1">
            <div class="box">
                <div class="jdl">
                    <h3>Pembayaran</h3>
                    <p>Silahkan lakukan pembayaran sesuai dengan metode yang tersedia.</p>
                </div>

                <form id="mainForm">
                    <div class="info">
                        <div>
                            <label>Nama Pemesan</label>
                            <div class="readonly-field" id="nama">John Doe</div>
                        </div>
                        <div>
                            <label>Alamat</label>
                            <div class="readonly-field" id="alamat">Jl. Contoh No.123, Jakarta</div>
                        </div>
                        <div>
                            <label>Type Motor (CC)</label>
                            <div class="readonly-field" id="type">Yamaha R15 - 150 CC</div>
                        </div>
                    </div>

                    <div>
                        <label for="lama">Lama Sewa (hari)</label>
                        <input type="number" id="lama" name="lama" min="1" placeholder="Masukkan jumlah hari" required>
                    </div>

                    <div>
                        <label for="harga">Total Harga</label>
                        <input type="text" id="harga" name="harga" value="Rp 150.000" readonly>
                    </div>

                    <button type="submit">Submit Pembayaran</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <h3>Pilih Metode Pembayaran</h3>
            <div class="payment-option" data-method="DANA">DANA</div>
            <div class="payment-option" data-method="QRIS">QRIS</div>
            <div class="payment-option" data-method="GOPAY">GOPAY</div>
            <div class="payment-option" data-method="TUNAI">Tunai</div>

            <div id="tunai-input">
                <label>Masukkan Nominal Tunai</label>
                <input type="text" id="tunaiNominal" placeholder="Masukkan nominal" />
                <button id="kirimTunai">Kirim</button>
            </div>
        </div>
    </div>

    <!-- Alert container -->
    <div id="alertContainer"></div>

    <script>
        const mainForm = document.getElementById('mainForm');
        const modal = document.getElementById('paymentModal');
        const tunaiInput = document.getElementById('tunai-input');
        const alertContainer = document.getElementById('alertContainer');
        let selectedMethod = '';

        function showAlert(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert';
            alertDiv.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>${message}</span>
            `;
            alertContainer.appendChild(alertDiv);

            // otomatis hilang setelah 2 detik
            setTimeout(() => {
                alertDiv.remove();
                window.location.href = '/'; // redirect ke home
            }, 2000);
        }

        mainForm.addEventListener('submit', function (e) {
            e.preventDefault();
            modal.style.display = 'flex';
        });

        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function () {
                selectedMethod = this.dataset.method;
                if (selectedMethod === 'TUNAI') {
                    tunaiInput.style.display = 'block';
                } else {
                    tunaiInput.style.display = 'none';
                    modal.style.display = 'none';
                    showAlert(`Pembayaran berhasil via ${selectedMethod}`);
                }
            });
        });

        document.getElementById('kirimTunai').addEventListener('click', function () {
            const nominal = document.getElementById('tunaiNominal').value;
            if (!nominal || isNaN(nominal) || nominal <= 0) {
                alert('Silahkan masukkan nominal yang valid');
                return;
            }
            modal.style.display = 'none';
            showAlert(`Pembayaran Tunai sebesar Rp ${nominal} berhasil`);
        });

        // close modal jika klik di luar content
        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</div> <!-- END ROOT ELEMENT -->