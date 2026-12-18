<!-- Modal Form Tambah/Edit Data -->
<div class="modal" id="dataModal">
    <div class="modal-overlay" onclick="closeModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Tambah Data Kunjungan</h3>
            <button class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="dataForm" method="POST" onsubmit="
            const btn = this.querySelector('.btn-submit');
            btn.innerHTML = 'Menyimpan...';
            setTimeout(() => { btn.disabled = true; closeModal(); }, 10);
        ">
            @csrf
            <input type="hidden" id="methodInput" name="_method" value="POST">
            <input type="hidden" name="tanggal" id="tanggalHidden">

            <div class="modal-body">
                <div class="form-group-modal">
                    <label class="form-label-modal">Tanggal</label>
                    <input type="text" id="tanggalDisplay" class="form-input-modal" readonly
                        style="background-color: #f0e6d3; cursor: not-allowed; display: block;">
                    <input type="date" id="tanggalInput" class="form-input-modal" style="display: none;"
                        value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-grid">
                    <div class="form-group-modal">
                        <label class="form-label-modal">PAUD/RA/KB</label>
                        <input type="number" name="paud" id="paud" class="form-input-modal" min="0" value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">SD</label>
                        <input type="number" name="sd" id="sd" class="form-input-modal" min="0" value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">SMP</label>
                        <input type="number" name="smp" id="smp" class="form-input-modal" min="0" value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">SMA</label>
                        <input type="number" name="sma" id="sma" class="form-input-modal" min="0" value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">WNA</label>
                        <input type="number" name="wna" id="wna" class="form-input-modal" min="0" value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">Umum</label>
                        <input type="number" name="umum" id="umum" class="form-input-modal" min="0" value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">Penelitian</label>
                        <input type="number" name="penelitian" id="penelitian" class="form-input-modal" min="0" value="0">
                    </div>
                </div>

                <hr style="margin: 25px 0; border-top: 2px dashed #ddd0b8;">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 style="color: #2c1810; font-weight: 600; margin: 0;">
                        <i class="fas fa-building text-primary me-2"></i>Detail Rombongan
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addInstitusiRow()">
                        <i class="fas fa-plus me-1"></i>Tambah
                    </button>
                </div>
                
                <div id="institusi-container">
                    <!-- Dynamic institusi rows will be appended here -->
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-modal btn-submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal" id="importModal">
    <div class="modal-overlay" onclick="closeImportModal()"></div>
    <div class="modal-content modal-import">
        <div class="modal-header">
            <h3>Import Data dari Excel/CSV</h3>
            <button class="modal-close" onclick="closeImportModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ url('/kunjungan/import') }}" method="POST" enctype="multipart/form-data" onsubmit="
            const btn = this.querySelector('.btn-submit');
            btn.innerHTML = '<i class=\'fas fa-spinner fa-spin\'></i> Mengimport...';
            setTimeout(() => { btn.disabled = true; closeImportModal(); }, 10);
        ">
            @csrf
            <div class="modal-body">
                <div class="import-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Format File:</strong>
                        <p>File Excel (.xlsx) dengan kolom: tanggal, paud, sd, smp, sma, wna, umum, penelitian</p>
                        <a href="{{ url('/kunjungan/template') }}" class="link-download">
                            <i class="fas fa-download"></i> Download Template Excel
                        </a>
                    </div>
                </div>

                <div class="form-group-modal">
                    <label class="form-label-modal">Pilih File</label>
                    <input type="file" name="file" accept=".csv,.xlsx,.xls" class="form-input-modal" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" onclick="closeImportModal()">Batal</button>
                <button type="submit" class="btn-modal btn-submit">
                    <i class="fas fa-upload"></i> Import Data
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/kunjungan-modal.css') }}">

<style>
    /* Specific overrides only if needed */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(4px);
    }

    .modal-content {
        position: relative;
        background: white;
        border-radius: 20px;
        width: 90%;
        max-width: 800px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: modalSlideIn 0.3s ease;
    }

    .modal-import {
        max-width: 600px;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        padding: 25px 30px;
        border-bottom: 2px solid #ddd0b8;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        color: #2c1810;
        font-size: 24px;
        margin: 0;
    }

    .modal-close {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: #f7e3de;
        color: #8c3226;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        background: #a93e32;
        color: white;
    }

    .modal-body {
        padding: 30px;
    }

    .form-group-modal {
        margin-bottom: 20px;
    }

    .form-label-modal {
        display: block;
        color: #7a5c4a;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-input-modal {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #ddd0b8;
        border-radius: 10px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-input-modal:focus {
        outline: none;
        border-color: #12b981;
        box-shadow: 0 0 0 3px rgba(201, 151, 58, 0.15);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }

    .modal-footer {
        padding: 20px 30px;
        border-top: 2px solid #ddd0b8;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }

    .btn-modal {
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cancel {
        background: #f0e6d3;
        color: #7a5c4a;
    }

    .btn-cancel:hover {
        background: #ddd0b8;
    }

    .btn-submit {
        background: linear-gradient(135deg, #0c2b21 0%, #0e7a55 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(61, 31, 14, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(61, 31, 14, 0.4);
    }

    .import-info {
        background: #faf3e0;
        border: 2px solid #ddd0b8;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        gap: 15px;
    }

    .import-info i {
        color: #0e7a55;
        font-size: 24px;
    }

    .import-info strong {
        color: #0c2b21;
        display: block;
        margin-bottom: 8px;
    }

    .import-info p {
        color: #7a5c4a;
        margin: 5px 0;
        font-size: 14px;
    }

    .link-download {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0e7a55;
        text-decoration: none;
        font-weight: 600;
        margin-top: 10px;
        font-size: 14px;
    }

    .link-download:hover {
        color: #0c2b21;
    }

    @media (max-width: 768px) {
        .modal-content {
            width: 95%;
            max-height: 95vh;
        }

        .form-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .modal-header {
            padding: 20px;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            flex-direction: column;
        }

        .btn-modal {
            width: 100%;
        }
    }
</style>

<script>
    function openModal(id = null) {
        const modal = document.getElementById('dataModal');
        const form = document.getElementById('dataForm');
        const modalTitle = document.getElementById('modalTitle');
        const methodInput = document.getElementById('methodInput');

        if (id) {
            // Edit mode (handled inside openModalWithData)
        } else {
            // Add mode
            modalTitle.textContent = 'Tambah Data Kunjungan';
            form.action = '{{ url('/kunjungan') }}';
            methodInput.value = 'POST';
            form.reset();
            
            // Adjust form for adding (Date picker visible)
            document.getElementById('tanggalDisplay').style.display = 'none';
            document.getElementById('tanggalInput').style.display = 'block';
            document.getElementById('tanggalInput').value = '{{ date('Y-m-d') }}';
            document.getElementById('tanggalInput').name = 'tanggal';
            document.getElementById('tanggalHidden').name = '';
            
            // Reset values
            ['paud','sd','smp','sma','wna','umum','penelitian'].forEach(cat => {
                document.getElementById(cat).value = 0;
            });
            
            // Clear dynamic rows
            document.getElementById('institusi-container').innerHTML = '';
        }

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function openModalWithData(id, tanggal, paud, sd, smp, sma, wna, umum, penelitian) {
        const modal = document.getElementById('dataModal');
        const form = document.getElementById('dataForm');
        const modalTitle = document.getElementById('modalTitle');
        const methodInput = document.getElementById('methodInput');

        // Set edit mode
        modalTitle.textContent = 'Edit Data Kunjungan';
        form.action = `/kunjungan/${id}`;
        methodInput.value = 'PUT';

        // Format tanggal untuk ditampilkan
        const date = new Date(tanggal);
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        const formattedDate = `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;

        // Setup form for editing (readonly text visible)
        document.getElementById('tanggalDisplay').style.display = 'block';
        document.getElementById('tanggalInput').style.display = 'none';
        document.getElementById('tanggalInput').name = '';
        document.getElementById('tanggalHidden').name = 'tanggal';

        // Fill form with data
        document.getElementById('tanggalHidden').value = tanggal;
        document.getElementById('tanggalDisplay').value = formattedDate;
        document.getElementById('paud').value = paud;
        document.getElementById('sd').value = sd;
        document.getElementById('smp').value = smp;
        document.getElementById('sma').value = sma;
        document.getElementById('wna').value = wna;
        document.getElementById('umum').value = umum;
        document.getElementById('penelitian').value = penelitian;

        // Clear dynamic rows, load existing details if any (using ajax or page refresh usually handled elsewhere)
        document.getElementById('institusi-container').innerHTML = '';
        document.getElementById('institusi-container').innerHTML = '<div class="alert alert-info py-2 small mb-0"><i class="fas fa-info-circle me-1"></i>Untuk mengedit detail rombongan, klik angka pada tabel.</div>';
        
        // Hide add detail button in edit mode to avoid complexity for now
        const addBtn = document.querySelector('button[onclick="addInstitusiRow()"]');
        if (addBtn) addBtn.style.display = 'none';

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('dataModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function addInstitusiRow() {
        const container = document.getElementById('institusi-container');
        const rowId = 'inst-row-' + Date.now();
        
        const html = `
            <div class="row mb-3 align-items-end" id="${rowId}" style="background: #faf6ef; padding: 10px; border-radius: 8px; border: 1px solid #ddd0b8;">
                <div class="col-md-4">
                    <label class="form-label-modal" style="font-size: 13px;">Kategori</label>
                    <select name="detail_kategori[]" class="form-input-modal" style="padding: 8px; font-size: 14px;" required>
                        <option value="paud">PAUD/RA/KB</option>
                        <option value="sd">SD</option>
                        <option value="smp">SMP</option>
                        <option value="sma">SMA</option>
                        <option value="wna">WNA</option>
                        <option value="umum">Umum</option>
                        <option value="penelitian">Penelitian</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label-modal" style="font-size: 13px;">Nama Sekolah / Rombongan</label>
                    <input type="text" name="detail_institusi[]" class="form-input-modal" style="padding: 8px; font-size: 14px;" placeholder="Nama Sekolah / Rombongan" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label-modal" style="font-size: 13px;">Jumlah</label>
                    <input type="number" name="detail_jumlah[]" class="form-input-modal" style="padding: 8px; font-size: 14px;" min="1" value="1" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-danger w-100" style="height: 38px;" onclick="document.getElementById('${rowId}').remove()">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', html);
    }

    function openImportModal() {
        const modal = document.getElementById('importModal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeImportModal() {
        const modal = document.getElementById('importModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
</script>
