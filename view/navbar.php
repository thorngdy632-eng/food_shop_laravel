<header id="mainHeader">
  <div class="header-inner">
    <div class="header-left" style="display: flex; align-items: center; gap: 15px;">
      <button class="user-toggle-btn" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars"></i>
      </button>

      <a class="logo" href="#">
        <img src="assets/Overal/logo.png" alt="Logo" style="width: 45px; height: 45px;"> 
        <span class="logo-text">THORNG DY'S SHOP</span>
      </a>
    </div>

    <nav class="nav-links">
      <a href="#" class="nav-active">ម៉ឺនុយ</a>
      <a href="#">អំពីយើង</a>
      <a href="#">កក់តុ</a>
      <a href="#">សេវាកម្ម</a>
      <a href="#">ទំនាក់ទំនង</a>
      <a href="#">ការងារ</a>
    </nav>

    <div class="header-actions">
      <button class="cart-btn" onclick="toggleCart()">
        <i class="fa-solid fa-bag-shopping"></i>
        <span class="cart-count" id="cartCount">0</span>
      </button>
    </div>
  </div>

<div class="user-sidebar" id="userSidebar">
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="sidebar-header" style="text-align: center; padding: 20px 0; border-bottom: 1px solid #eee;">
            <?php 
    $display_image = (!empty($_SESSION['user_image']) && $_SESSION['user_image'] !== '') 
                     ? $_SESSION['user_image'] 
                     : 'default.jfif'; 
?>

<img src="assets/profiles/<?php echo $display_image; ?>?v=<?php echo time(); ?>" 
     class="user-avatar" 
     style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid #a6e7a0; object-fit: cover;">
            
            <h3 style="margin: 10px 0 5px; color: #333;"><?php echo $_SESSION['user_name']; ?></h3>
            <span class="role-badge" style="background: #e0e0e0; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem;">
                <?php echo ucfirst($_SESSION['user_role']); ?>
            </span>
        </div>

        <ul class="sidebar-menu" style="list-style: none; padding: 20px;">
            <li onclick="toggleProfileModal()" style="padding: 12px 0; cursor: pointer;">
                <i class="fa-solid fa-user"></i> My Profile
            </li>
            <li style="padding: 12px 0; cursor: pointer;">
                <i class="fa-solid fa-clock-rotate-left"></i> Order History
            </li>
            <a href="backend/logout.php" style="text-decoration: none; color: #e74c3c;">
                <li style="padding: 12px 0; cursor: pointer;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </li>
            </a>
        </ul>

    <?php else: ?>
        <div class="sidebar-header" style="text-align: center; padding: 40px 20px;">
            <div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fa-solid fa-user-slash" style="font-size: 2rem; color: #ccc;"></i>
            </div>
            <h3 style="color: #333;">សូមស្វាគមន៍!</h3>
            <p style="font-size: 0.85rem; color: #777; margin-bottom: 25px;">សូមចូលប្រើប្រាស់ ដើម្បីធ្វើការបញ្ជាទិញ</p>
            
            <div style="display: flex; flex-direction: column; gap: 10px; padding: 0 10px;">
                <a href="register&login/auth.php" class="btn-auth-login" style="background: #4dff47; color: white; padding: 12px; border-radius: 10px; text-decoration: none; font-weight: bold; transition: 0.3s;">
                    ចូលប្រើប្រាស់ (Login)
                </a>
                <a href="register&login/auth.php" class="btn-auth-register" style="border: 2px solid #4dff47; color: #4dff47; padding: 10px; border-radius: 10px; text-decoration: none; font-weight: bold; transition: 0.3s;">
                    ចុះឈ្មោះ (Register)
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<div id="profileModal" class="modal-overlay" style="display: none;">
    <div class="profile-card">
        <div class="modal-header">
            <h3><i class="fa-solid fa-user-gear"></i> កែសម្រួលព័ត៌មានផ្ទាល់ខ្លួន</h3>
            <span class="close-modal" onclick="toggleProfileModal()">&times;</span>
        </div>
        
        <form action="backend/update_profile.php" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
                
                <div class="profile-upload-section">
                    <div class="image-container">
                        <img src="assets/profiles/<?php echo !empty($_SESSION['user_image']) ? $_SESSION['user_image'] : 'default.jfif'; ?>" 
                             id="previewImg" alt="Profile">
                        <label for="fileInput" class="upload-icon">
                            <i class="fa-solid fa-camera"></i>
                        </label>
                    </div>
                    <p style="font-size: 0.8rem; color: #777; margin-top: 5px;">ប្តូររូបភាព Profile</p>
                    <input type="file" id="fileInput" name="profile_image" accept="image/*" onchange="previewFile()" style="display: none;">
                </div>

                <div class="input-field">
                    <label><i class="fa-solid fa-id-card"></i> ឈ្មោះពេញ</label>
                    <input type="text" name="fullname" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required placeholder="បញ្ចូលឈ្មោះពេញរបស់អ្នក">
                </div>
                
                <div class="input-field">
                    <label><i class="fa-solid fa-pen-to-square"></i> ជីវប្រវត្តិ (Biographical Info)</label>
                    <textarea name="bio" rows="3" placeholder="រៀបរាប់ខ្លីៗពីខ្លួនអ្នក..."><?php echo htmlspecialchars($_SESSION['user_bio'] ?? ''); ?></textarea>
                </div>

                <div class="security-divider">
                    <span>សុវត្ថិភាពគណនី</span>
                </div>
                
                <div class="input-field">
                    <label style="color: #e74c3c;"><i class="fa-solid fa-lock"></i> លេខសម្ងាត់ចាស់ (តម្រូវឱ្យមាន)</label>
                    <input type="password" name="old_password" placeholder="បញ្ជាក់លេខសម្ងាត់ចាស់ (តែពេលចង់ដូរលេខថ្មី)">
                </div>

                <div class="input-field">
                    <label><i class="fa-solid fa-key"></i> លេខសម្ងាត់ថ្មី (ទុកទទេបើមិនដូរ)</label>
                    <input type="password" name="new_password" placeholder="បញ្ចូលលេខសម្ងាត់ថ្មី (បើមាន)">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" name="update_profile" class="btn-update">
                    <i class="fa-solid fa-floppy-disk"></i> រក្សាទុកការផ្លាស់ប្តូរ
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Modal Styling */
.modal-overlay {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.6); z-index: 9999;
    display: flex; justify-content: center; align-items: center;
    backdrop-filter: blur(4px);
}
.profile-card {
    background: #fff; width: 95%; max-width: 450px;
    border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    overflow: hidden; animation: modalFadeIn 0.3s ease;
}
.modal-header {
    background: #f8f9fa; padding: 20px;
    display: flex; justify-content: space-between; align-items: center;
    border-bottom: 1px solid #eee;
}
.modal-header h3 { margin: 0; font-size: 1.2rem; color: #333; }
.close-modal { font-size: 28px; cursor: pointer; color: #999; transition: 0.2s; }
.close-modal:hover { color: #e74c3c; }

.modal-body { padding: 20px; max-height: 75vh; overflow-y: auto; }

/* Profile Image Upload */
.profile-upload-section { text-align: center; margin-bottom: 20px; }
.image-container { position: relative; display: inline-block; }
.image-container img {
    width: 110px; height: 110px; border-radius: 50%;
    object-fit: cover; border: 4px solid #4dff47; padding: 3px;
}
.upload-icon {
    position: absolute; bottom: 5px; right: 5px;
    background: #4dff47; color: white; width: 32px; height: 32px;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    cursor: pointer; border: 2px solid white; transition: 0.3s;
}
.upload-icon:hover { transform: scale(1.1); background: #3edb39; }

/* Input Styling */
.input-field { margin-bottom: 15px; }
.input-field label { display: block; margin-bottom: 7px; font-weight: 600; font-size: 0.9rem; color: #555; }
.input-field input, .input-field textarea {
    width: 100%; padding: 12px; border: 1px solid #ddd;
    border-radius: 10px; font-size: 14px; transition: 0.3s;
}
.btn-auth-login:hover {
    background: #3edb39 !important;
    box-shadow: 0 4px 12px rgba(77, 255, 71, 0.3);
}

.btn-auth-register:hover {
    background: rgba(77, 255, 71, 0.1);
}

/* លាក់ប៊ូតុង My Profile បើមិនទាន់ Login */
#openProfile {
    display: <?php echo isset($_SESSION['user_id']) ? 'block' : 'none'; ?>;
}
.input-field input:focus, .input-field textarea:focus {
    border-color: #4dff47; outline: none; box-shadow: 0 0 8px rgba(77,255,71,0.2);
}

.security-divider {
    display: flex; align-items: center; text-align: center; margin: 25px 0 15px;
}
.security-divider::before, .security-divider::after {
    content: ''; flex: 1; border-bottom: 1px solid #eee;
}
.security-divider span { padding: 0 10px; font-size: 0.8rem; color: #aaa; text-transform: uppercase; }

.btn-update {
    width: 100%; padding: 14px; background: #4dff47; border: none;
    border-radius: 12px; color: white; font-weight: bold; font-size: 1rem;
    cursor: pointer; transition: 0.3s;
}
.btn-update:hover { background: #3edb39; box-shadow: 0 5px 15px rgba(77,255,71,0.3); }
#mainHeader {
    position: -webkit-sticky; /* សម្រាប់ Safari */
    position: sticky;
    top: 0;
    z-index: 1000; /* ដើម្បីឱ្យវាហោះនៅពីលើ Content ផ្សេងៗ */
    background-color: #5a5353; /* ប្រាកដថាវាមានពណ៌ផ្ទៃខាងក្រោយដើម្បីកុំឱ្យធ្លុះឃើញអក្សរខាងក្រោម */
    width: 100%;
    
}

@keyframes modalFadeIn {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<script>
function previewFile() {
    const preview = document.getElementById('previewImg');
    const file = document.getElementById('fileInput').files[0];
    const reader = new FileReader();
    reader.onloadend = () => preview.src = reader.result;
    if (file) reader.readAsDataURL(file);
}

function toggleProfileModal() {
    const modal = document.getElementById('profileModal');
    modal.style.display = (modal.style.display === 'none' || modal.style.display === '') ? 'flex' : 'none';
}

window.onclick = (event) => {
    const modal = document.getElementById('profileModal');
    if (event.target == modal) toggleProfileModal();
}
</script>

<style>
/* CSS សម្រាប់ Profile Modal */
.modal-overlay {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.5); z-index: 2000;
    display: flex; justify-content: center; align-items: center;
}
.profile-card {
    background: white; width: 90%; max-width: 400px;
    border-radius: 15px; padding: 20px; animation: slideIn 0.3s ease;
}
.modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; }
.close-modal { font-size: 24px; cursor: pointer; color: #888; }
.input-group-profile { margin: 15px 0; text-align: left; }
.input-group-profile label { display: block; margin-bottom: 5px; font-size: 14px; color: #666; }
.input-group-profile input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
.btn-update { width: 100%; padding: 12px; background: #4dff47; border: none; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; }
@keyframes slideIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<!-- <script>
function toggleProfileModal() {
    const modal = document.getElementById('profileModal');
    modal.style.display = (modal.style.display === 'none' || modal.style.display === '') ? 'flex' : 'none';
}
// បិទ Modal ពេលចុចខាងក្រៅកាត
window.onclick = function(event) {
    const modal = document.getElementById('profileModal');
    if (event.target == modal) { toggleProfileModal(); }
}
</script> -->
  </div>
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
</header>