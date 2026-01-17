function initQRCanvases() {
  if (typeof QRCode === "undefined") return;
  document.querySelectorAll(".qr").forEach((container) => {
    const value = container.dataset.qrValue;
    if (value) {
      container.innerHTML = "";
      new QRCode(container, {
        text: value,
        width: container.clientWidth || 120,
        height: container.clientHeight || 120,
        colorDark: "#0fd976",
        colorLight: "#050608",
        correctLevel: QRCode.CorrectLevel.M,
      });
    }
  });
}

async function submitScan(formData) {
  const response = await fetch("php/scan_handler.php", {
    method: "POST",
    body: formData,
  });
  return response.json();
}

function initScanner() {
  const video = document.getElementById("videoPreview");
  const canvas = document.getElementById("scanCanvas");
  const statusLabel = document.getElementById("scanStatus");
  const tokenInput = document.getElementById("studentToken");
  const sessionSelect = document.getElementById("sessionSelect");

  if (!video || !canvas || !statusLabel || !tokenInput) return;

  const ctx = canvas.getContext("2d");
  const constraints = { video: { facingMode: "environment" } };
  let detector = null;

  if ("BarcodeDetector" in window) {
    detector = new BarcodeDetector({ formats: ["qr_code"] });
  }

  navigator.mediaDevices
    ?.getUserMedia(constraints)
    .then((stream) => {
      video.srcObject = stream;
      statusLabel.textContent = "Flux vidéo actif. Scannez un QR étudiant...";
      requestAnimationFrame(tick);
    })
    .catch(() => {
      statusLabel.textContent =
        "Impossible d'accéder à la caméra. Saisissez le QR manuellement.";
    });

  function tick() {
    if (video.readyState === video.HAVE_ENOUGH_DATA) {
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
      if (detector) {
        detector
          .detect(video)
          .then((barcodes) => {
            barcodes.forEach((code) => processCode(code.rawValue));
          })
          .catch(() => {
            // ignore detection errors
          });
      }
    }
    requestAnimationFrame(tick);
  }

  function processCode(data) {
    if (!data || !data.startsWith("student:")) return;
    tokenInput.value = data.replace("student:", "");
    if (!sessionSelect.value) {
      statusLabel.textContent = "Sélectionnez une séance avant de scanner.";
      return;
    }
    statusLabel.textContent = "QR détecté, enregistrement...";
    const formData = new FormData();
    formData.append("session_id", sessionSelect.value);
    formData.append("student_token", tokenInput.value);
    submitScan(formData)
      .then((result) => {
        statusLabel.textContent = result.message;
      })
      .catch(() => {
        statusLabel.textContent = "Erreur lors de l'enregistrement.";
      });
  }
}

document.addEventListener("DOMContentLoaded", () => {
  initQRCanvases();
  initScanner();
});
