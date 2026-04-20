<?php 
include 'includes/header.php'; 

$stmt = $pdo->query("SELECT * FROM gallery ORDER BY id DESC");
$images = $stmt->fetchAll();
?>

<section class="hero" style="height: 50vh; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('<?php echo $settings['hero_bg'] ?? 'assets/images/hero-bg.jpg'; ?>');">
    <div data-aos="fade-up">
        <h1 class="brand">Campus Gallery</h1>
        <p>Capturing the vibrant life and moments at Moon Kingdom.</p>
    </div>
</section>

<section>
    <div class="section-title" data-aos="fade-up">
        <h2>Visual Journey</h2>
        <span></span>
    </div>

    <div class="gallery-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
        <?php if (empty($images)): ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                <p style="color: var(--text-muted);">No images found in the gallery yet.</p>
            </div>
        <?php else: ?>
            <?php foreach($images as $img): ?>
                <div class="gallery-card glass" data-aos="zoom-in" onclick="openModal('<?php echo $img['image_path']; ?>', '<?php echo addslashes($img['caption']); ?>')" style="cursor: pointer; border-radius: 10px; overflow: hidden; position: relative;">
                    <img src="<?php echo $img['image_path']; ?>" alt="<?php echo $img['caption']; ?>" style="width: 100%; height: 250px; object-fit: cover; transition: var(--transition);">
                    <div class="gallery-overlay" style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 10px; background: rgba(0,0,0,0.7); text-align: center;">
                        <h4 style="font-size: 0.9rem; margin: 0; color: var(--primary);"><?php echo $img['caption'] ? $img['caption'] : 'View Image'; ?></h4>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Image Modal -->
<div id="imageModal" class="modal" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.9); backdrop-filter: blur(5px);">
    <span class="close" onclick="closeModal()" style="position: absolute; top: 20px; right: 35px; color: var(--primary); font-size: 40px; font-weight: bold; cursor: pointer; transition: 0.3s;">&times;</span>
    <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%;">
        <img class="modal-content glass" id="modalImg" style="max-width: 80%; max-height: 70vh; object-fit: contain; border: 2px solid var(--primary); border-radius: 10px; padding: 5px;">
        <div id="modalCaption" style="text-align: center; color: var(--primary); padding-top: 20px; font-size: 1.5rem; font-family: 'Outfit', sans-serif; letter-spacing: 1px;"></div>
    </div>
</div>

<script>
function openModal(src, caption) {
    document.getElementById("imageModal").style.display = "block";
    document.getElementById("modalImg").src = src;
    document.getElementById("modalCaption").innerHTML = caption;
}
function closeModal() {
    document.getElementById("imageModal").style.display = "none";
}
// Close modal when clicking outside the image
window.onclick = function(event) {
    var modal = document.getElementById("imageModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

<?php include 'includes/footer.php'; ?>
