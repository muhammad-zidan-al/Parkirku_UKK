let currentTarget = '';
let currentIdParkir = null;
const video = document.getElementById('webcam-video');
const canvas = document.getElementById('camera-canvas');

function openCamera(target, id = null) {
    currentTarget = target;
    currentIdParkir = id;
    $('#cameraModal').modal('show');

    navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: "environment"
            }
        })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => alert("Kamera tidak dapat diakses: " + err));
}

function takeSnapshot() {
    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    const imageData = canvas.toDataURL('image/png');

    if (currentTarget === 'masuk') {
        document.getElementById('foto_masuk').value = imageData;
        const img = document.getElementById('img-preview-masuk');
        img.src = imageData;
        img.style.display = 'block';
        document.getElementById('placeholder-masuk').style.display = 'none';
    } else {
        const img = document.getElementById(`img-preview-keluar-${currentIdParkir}`);
        img.src = imageData;
        img.style.display = 'block';
        document.getElementById(`placeholder-keluar-${currentIdParkir}`).style.display = 'none';

        const formKeluar = document.querySelector(`#form-keluar-${currentIdParkir}`);
        if (formKeluar) {
            formKeluar.querySelector('input[name="foto_keluar"]').value = imageData;
        }
    }
    stopCamera();
}

function stopCamera() {
    const stream = video.srcObject;
    if (stream) {
        const tracks = stream.getTracks();
        tracks.forEach(track => track.stop());
    }
    $('#cameraModal').modal('hide');
}

$(document).ready(function() {
    // Validasi Form Masuk
    $('form[action="petugas/tambah_transaksi.php"]').on('submit', function(e) {
        const foto = $('#foto_masuk').val();
        if (!foto || foto === "") {
            e.preventDefault();
            alert("PERINGATAN: Foto kendaraan masuk wajib diambil sebelum masuk area parkir!");
        }
    });

    // Validasi Form Keluar (Dynamic Form dalam Modal)
    $(document).on('submit', '[id^="form-keluar-"]', function(e) {
        const foto = $(this).find('input[name="foto_keluar"]').val();
        if (!foto || foto === "") {
            e.preventDefault();
            alert("PERINGATAN: Foto kendaraan keluar wajib diambil sebelum proses keluar!");
        }
    });
});