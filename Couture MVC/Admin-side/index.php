<?php
require_once('../controllers/AdminController.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin = new AdminController();
    $admin->login($_POST['id'], $_POST['password']);
}

$page_title = "Admin Login";
$background_image = "header-img.png";
ob_start();
?>

<div class="form-container">
    <div class="text-center mb-4">
        <div style="font-family: 'Bodoni Moda', serif; font-size: 2.5rem; font-weight: 600; color: #222; margin-bottom: 10px;">
            AMEL SUPER STYLES
        </div>
        <div style="color: #666; font-size: 1rem; letter-spacing: 2px; margin-bottom: 30px;">
            ADMIN PORTAL
        </div>
    </div>

    <form action="" method="post">
        <table class="table-form">
            <tr>
                <td width="30%">Admin:</td>
                <td><input type="text" name="id" placeholder="Enter your admin ID" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" placeholder="Enter your password" required></td>
            </tr>
        </table>
        
        <button type="submit" class="btn-submit">Login</button>
    </form>
</div>

<!-- Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Amel Super Styles</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include('template.php');
?>