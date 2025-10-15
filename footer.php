</main> <!-- Closing the main container -->

<footer>
    <div class="footer-container">
        <div>
            <h3><i class="fas fa-phone"></i> Contact Us</h3>
            <p><i class="fas fa-map-marker-alt"></i> Address: Saudi Electronic University</p>
            <p><i class="fas fa-envelope"></i> Email: cafe@university.com</p>
            <p><i class="fas fa-phone"></i> Phone: 0552549831</p>
        </div>
        <div>
            <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
            <a href="https://www.google.com/maps?q=24.813451,46.668668" target="_blank">
                <img src="pic/location.jpg" alt="Location Map" width="300" height="200">
            </a>
        </div>
        <div>
            <h3><i class="fas fa-code"></i> Developed By:</h3>
            <ul>
                <li><i class="fas fa-user"></i> Abeer - <a href="mailto:S200134233@seu.edu.sa">S200134233@seu.edu.sa</a></li>
                <li><i class="fas fa-user"></i> Rawan - <a href="mailto:S210052638@seu.edu.sa">S210052638@seu.edu.sa</a></li>
                <li><i class="fas fa-user"></i> Rwydh - <a href="mailto:S210049254@seu.edu.sa">S210049254@seu.edu.sa</a></li>
                <li><i class="fas fa-user"></i> Shahad - <a href="mailto:S210047244@seu.edu.sa">S210047244@seu.edu.sa</a></li>
                <li><i class="fas fa-user"></i> Shroq - <a href="mailto:S210049962@seu.edu.sa">S210049962@seu.edu.sa</a></li>
            </ul>
        </div>
    </div>
</footer>

<div class="copyright-footer">
    <p>&copy; 2025 University Cafeteria - All rights reserved</p>
</div>

<script src="main.js"></script>
</body>
</html>
<?php
// Close database connection if it exists
if (isset($conn) && $conn) {
    $conn->close();
}
?>