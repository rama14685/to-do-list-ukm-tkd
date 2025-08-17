<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kegiatan UKM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <header>
            <div class="header-top">
                <h1>Manajemen Kegiatan</h1>
                <button id="recap-btn" class="recap-btn">🏆 Rekap</button>
            </div>
            <p>Rencanakan agendamu dengan detail.</p>
        </header>
        
        <div id="calendar-container">
            <div class="calendar-header">
                <button id="prev-month-btn">&lt;</button>
                <h2 id="month-year-header"></h2>
                <button id="next-month-btn">&gt;</button>
            </div>
            <div class="calendar-weekdays">
                <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
            </div>
            <div id="calendar-grid" class="calendar-grid">
                </div>
        </div>

        <div id="calendar-actions" class="calendar-actions">
            <button id="show-all-btn" class="show-all-btn" style="display: none;">Tampilkan Semua</button>
        </div>

        <div class="activity-section-header">
            <h3 id="activity-list-title">Semua Kegiatan</h3>
        </div>
        
        <main>
            <ul id="activity-list">
                </ul>
        </main>

        <button id="add-activity-modal-btn" class="fab">+</button>
    </div>

    <div id="add-activity-modal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Kegiatan Baru</h2>
                <button class="close-btn" data-target="add-activity-modal">&times;</button>
            </div>
            <form id="activity-form">
                <input type="text" id="activity-title-input" placeholder="Nama kegiatan baru..." required>
                <div class="datetime-inputs">
                    <input type="date" id="activity-date-input" title="Tanggal Kegiatan" required>
                    <input type="time" id="activity-time-input" title="Waktu Kegiatan" required>
                </div>
                <button type="submit" id="add-activity-btn">Simpan Kegiatan</button>
            </form>
        </div>
    </div>
    
    <div id="sub-task-modal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modal-activity-title">Judul Kegiatan</h2>
                <button class="close-btn" data-target="sub-task-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="sub-task-form">
                    <input type="text" id="sub-task-input" placeholder="Tambah sub-tugas baru...">
                    <button type="submit">Tambah</button>
                </form>
                <ul id="sub-task-list">
                    </ul>
            </div>
        </div>
    </div>

    <div id="recap-modal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Rekap Kegiatan Selesai</h2>
                <button class="close-btn" data-target="recap-modal">&times;</button>
            </div>
            <div class="modal-body">
                <ul id="recap-list">
                    </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script src="script.js"></script>
</body>
</html>