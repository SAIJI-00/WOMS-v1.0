$(document).ready(function() {
    $('.upload-input').each(function() {
        let fileInput = $(this);
        let uploadForm = fileInput.closest('form');
        let resultElement = $('#result');

        if (uploadForm.length) {
            uploadForm.on('submit', function(event) {
                event.preventDefault();

                let file = fileInput[0].files[0];

                if (file) {
                    let reader = new FileReader();

                    reader.onload = function(e) {
                        let img = new Image();
                        img.src = e.target.result;

                        img.onload = function() {
                            let canvas = document.createElement('canvas');
                            let ctx = canvas.getContext('2d');

                            canvas.width = img.width;
                            canvas.height = img.height;
                            ctx.drawImage(img, 0, 0);

                            let imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                            let pixels = imageData.data;

                            let isTransparent = false;
                            for (let i = 3; i < pixels.length; i += 4) {
                                if (pixels[i] === 0) {
                                    isTransparent = true;
                                    break;
                                }
                            }

                            if (isTransparent) {
                                uploadForm.off('submit').submit(); // Ensure form submits normally
                            } else {
                                resultElement.text('The image does not contain transparency.');
                            }
                        };
                    };

                    reader.readAsDataURL(file);
                }
            });
        }
    });
});
