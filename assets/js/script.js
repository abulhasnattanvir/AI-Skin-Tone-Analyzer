jQuery(document).ready(function ($) {

    const preview = document.getElementById('scm-preview');
    const canvas = document.getElementById('scm-canvas');
    const ctx = canvas.getContext('2d');
    const loader = document.getElementById('scm-loader');
    const detectedToneInput = document.getElementById('detected_tone');

    $('#face_image').on('change', function (e) {

        const file = e.target.files[0];

        if (!file) {
            return;
        }

        // Hide previous results and show loader
        $('#scm-results').html('');
        loader.style.display = 'block';

        const reader = new FileReader();

        reader.onload = function (event) {

            preview.src = event.target.result;
            preview.style.display = 'block';

            preview.onload = function () {
                detectSkinTone(preview);
            };
        };

        reader.readAsDataURL(file);
    });

    async function detectSkinTone(image) {
        let faceMesh = null;
        try {
            // Initialize FaceMesh
            faceMesh = new FaceMesh({
                locateFile: (file) => {
                    return `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`;
                }
            });

            faceMesh.setOptions({
                maxNumFaces: 1,
                refineLandmarks: true,
                minDetectionConfidence: 0.5,
                minTrackingConfidence: 0.5
            });

            faceMesh.onResults((results) => {
                loader.style.display = 'none';

                if (!results.multiFaceLandmarks || results.multiFaceLandmarks.length === 0) {
                    alert('No face detected. Please try another photo with a clear view of your face.');
                    return;
                }

                const landmarks = results.multiFaceLandmarks[0];
                analyzeSkin(image, landmarks);
            });

            // Process the image
            await faceMesh.send({image: image});
        } catch (error) {
            loader.style.display = 'none';
            console.error('Error in detectSkinTone:', error);
            alert('Error processing image. Please try again with a different photo.');
        } finally {
            // Clean up FaceMesh resources
            if (faceMesh) {
                faceMesh.close();
            }
        }
    }

    function analyzeSkin(image, landmarks) {
        canvas.width = image.width;
        canvas.height = image.height;

        ctx.drawImage(image, 0, 0);

        // Sample multiple points on cheeks for better accuracy
        const cheekIndices = [
            // Left cheek
            234, 93, 132, 58, 172, 136, 150, 149, 176, 148, 152,
            // Right cheek
            454, 323, 361, 288, 397, 365, 379, 378, 400, 377, 152
        ];

        let rTotal = 0;
        let gTotal = 0;
        let bTotal = 0;
        let count = 0;

        cheekIndices.forEach(index => {
            if (landmarks[index]) {
                const x = landmarks[index].x * canvas.width;
                const y = landmarks[index].y * canvas.height;
                const size = 15; // Smaller sample size for multiple points

                const imageData = ctx.getImageData(
                    Math.max(0, x - size / 2),
                    Math.max(0, y - size / 2),
                    Math.min(size, canvas.width - x + size / 2),
                    Math.min(size, canvas.height - y + size / 2)
                );

                const data = imageData.data;
                for (let i = 0; i < data.length; i += 4) {
                    rTotal += data[i];
                    gTotal += data[i + 1];
                    bTotal += data[i + 2];
                    count++;
                }
            }
        });

        if (count === 0) {
            alert('Could not analyze skin tone. Please try another photo.');
            return;
        }

        const r = Math.floor(rTotal / count);
        const g = Math.floor(gTotal / count);
        const b = Math.floor(bTotal / count);

        console.log('Average RGB:', r, g, b);

        let tone = detectUndertone(r, g, b);
        console.log('Detected Tone:', tone);

        // Store the detected tone in the hidden input
        detectedToneInput.value = tone;
    }

    function detectUndertone(r, g, b) {
        // Improved skin tone detection
        if (r > b && g > b && Math.abs(r - g) < 15) {
            return 'warm';
        }

        if (b > r && b > g) {
            return 'cool';
        }

        return 'neutral';
    }

    $('#scm-upload-form').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        formData.append('action', 'scm_process_image');

        $.ajax({
            url: scm_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {
                if (response.success) {
                    $('#scm-results').html(response.data.html);
                } else {
                    $('#scm-results').html('<div class="scm-message error">Error processing request. Please try again.</div>');
                }
            },
            error: function () {
                $('#scm-results').html('<div class="scm-message error">Connection error. Please check your internet and try again.</div>');
            }
        });
    });
});