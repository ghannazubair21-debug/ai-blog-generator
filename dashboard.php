<?php include "includes/header.php"; ?>

<div class="container mt-4">
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#generate">Generate Blog</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="history.php">History</a>
        </li>
        <li class="navbar-nav nav-item ms-auto">
            <a href="logout.php" class= "btn btn-primary" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <div id="generate" class="tab-pane fade show active">
            <div class="d-flex justify-content-center mt-5">
                <form id="blogForm" class="ai-card glow mx-auto" style="max-width:670px">
                    <input class="form-control mb-3" name="topic" placeholder="Blog Topic" required>
                    <input class="form-control mb-3" name="keywords" placeholder="Keywords (comma separated)" required>
                    <textarea name="custom_prompt" class="form-control mb-3" 
                      placeholder="Custom instructions for AI (optional)"
                      rows="3"></textarea>
                    
                    <select class="form-select mb-3" name="tone">
                        <option value="Professional">Professional</option>
                        <option value="Casual">Casual</option>
                        <option value="Friendly">Friendly</option>
                        <option value="Formal">Formal</option>
                        <option value="Conversational">Conversational</option>
                    </select>
                    
                    <!-- Add this after your tone/length selects in the form -->

                    <select class="form-control mb-3" name="length">
                        <option value="Short">Short (300-600 words)</option>
                        <option value="Medium" selected>Medium (600-1200 words)</option>
                    </select>
                    
                    <button type="submit" class="btn btn-primary">Generate Blog</button>
                </form>
            </div>

            <div id="outputWrapper" class="output-wrapper d-none mt-4">
                <h2 class="output-title">Generated Blog</h2>
               
                <div id="output" class="output-content p-4" style="
                    background: #0f172a;
                    border-radius: 12px;
                    border: 1px solid #1e293b;
                    color: #e2e8f0;
                    line-height: 1.8;
                "></div>
            </div>
        </div>
    </div>
</div>


<?php include "includes/footer.php"; ?>