// Fungsi untuk Jam Real-time
function updateClock() {
    const now = new Date();
    const timeStr = now.getHours().toString().padStart(2, '0') + ":" +
        now.getMinutes().toString().padStart(2, '0') + ":" +
        now.getSeconds().toString().padStart(2, '0');
    document.getElementById('realtime-clock').textContent = timeStr;
}
setInterval(updateClock, 1000);
updateClock();