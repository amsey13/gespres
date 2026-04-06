@extends('layouts.mainadmin')
@section('contenu')


<div class="container text-center mt-4">
    <h4>Scanner votre visage pour enregistrer la présence</h4>

    <video id="camera" width="400" height="300" autoplay style="border: 2px solid #ccc; border-radius: 10px;"></video>
    <br>
    <button class="btn btn-primary mt-2" id="captureBtn">Vérifier & Enregistrer</button>

    <!-- Modal pour afficher les photos des employés disponibles -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Employés disponibles</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" id="modalBody" style="display:flex; flex-wrap:wrap; gap:10px;"></div>
        </div>
      </div>
    </div>
</div>

<!-- Spinner de chargement -->
<div id="loadingSpinner" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7); z-index:9999; justify-content:center; align-items:center;">
    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
      <span class="visually-hidden">Chargement...</span>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const video = document.getElementById('camera');
        const captureBtn = document.getElementById('captureBtn');
        const modalBody = document.getElementById('modalBody');
        const photoModal = new bootstrap.Modal(document.getElementById('photoModal'));
        const spinner = document.getElementById('loadingSpinner');

        // --- ACCÈS À LA CAMÉRA ---
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                video.srcObject = stream;
            })
            .catch(error => {
                alert("Erreur d'accès à la caméra : " + error);
                console.error(error);
            });


        // --- CAPTURE DE L'IMAGE + ENVOI AU BACKEND ---
        captureBtn.addEventListener('click', () => {

            spinner.style.display = 'flex';

            // Capture l'image via Canvas
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            const photoData = canvas.toDataURL('image/png');

            fetch('{{ route("presence.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    photo: photoData
                })
            })
            .then(response => response.json())
            .then(data => {

                spinner.style.display = 'none';

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } 
                else if (data.employes_disponibles) {
                    modalBody.innerHTML = "";

                    data.employes_disponibles.forEach(emp => {
                        modalBody.innerHTML += `
                            <div style="text-align:center;">
                                <img src="${emp.employe_photo}" width="80" height="80"
                                    style="border-radius:50%;border:1px solid #ccc;">
                                <p style="font-size:12px;">${emp.employe_nom}</p>
                            </div>`;
                    });

                    photoModal.show();
                }
                else {
                    Swal.fire({
                        icon: 'error',
                        title: data.error || "Aucun visage reconnu",
                    });
                }
            })
            .catch(error => {
                spinner.style.display = 'none';
                console.error("Erreur Fetch :", error);
                Swal.fire({
                    icon: 'error',
                    title: "Erreur lors de la reconnaissance",
                    text: error.toString()
                });
            });

        });
    });
</script>


@endsection