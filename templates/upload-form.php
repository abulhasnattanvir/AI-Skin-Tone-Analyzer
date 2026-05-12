<div class="scm-wrapper">

    <div class="scm-header">
        <h2>AI Skin Tone Analyzer</h2>

        <p>
            Upload your face photo and get outfit color recommendations
            based on your skin tone.
        </p>
    </div>

    <form id="scm-upload-form" enctype="multipart/form-data">

        <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('scm_nonce')); ?>">

        <div class="form-group">

            <label for="face_image">
                Upload Your Photo
            </label>

            <input type="file" id="face_image" name="face_image" accept="image/png,image/jpeg,image/webp" required>

            <small>
                Supported: JPG, PNG, WEBP
            </small>

        </div>

        <div class="form-group">

            <label for="gender">
                Select Gender
            </label>

            <select id="gender" name="gender">

                <option value="male">
                    Male
                </option>

                <option value="female">
                    Female
                </option>

            </select>

        </div>

        <!-- Hidden detected tone -->

        <input type="hidden" id="detected_tone" name="detected_tone" value="">

        <!-- Image Preview -->

        <div class="scm-preview-wrapper">

            <img id="scm-preview" src="" alt="Preview" style="display:none;">

        </div>

        <!-- Hidden Canvas -->

        <canvas id="scm-canvas" style="display:none;"></canvas>

        <!-- Loader -->

        <div id="scm-loader" style="display:none;">
            Analyzing skin tone...
        </div>

        <button type="submit" class="submit-btn">
            Analyze My Skin Tone
        </button>

    </form>

    <div id="scm-results"></div>

</div>