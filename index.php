<?php
include 'includes/header.php';

$produits = [];
$api_url = 'https://dummyjson.com/products?limit=30';
$json_data = file_get_contents($api_url);

if ($json_data !== false) {
    $data = json_decode($json_data, true);
    if (isset($data['products']) && is_array($data['products'])) {
        $produits = $data['products'];
    }
}
?>

<div class="container my-4">
    <h1 class="mb-4">Nos Produits</h1>
    
    <div class="row">
        <?php foreach ($produits as $produit) : ?>
            <div class="col-sm-6 col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo htmlspecialchars($produit['thumbnail']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($produit['title']); ?>"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($produit['title']); ?></h5>
                        <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($produit['description'], 0, 80)) . '...'; ?></p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3">
                            <span class="h5 mb-0 text-success"><?php echo number_format($produit['price'], 2, ',', ' '); ?> €</span>
                            <form method="POST" action="actions/ajouter_panier.php">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($produit['id']); ?>">
                                <input type="hidden" name="title" value="<?php echo htmlspecialchars($produit['title']); ?>">
                                <input type="hidden" name="price" value="<?php echo htmlspecialchars($produit['price']); ?>">
                                <input type="hidden" name="thumbnail" value="<?php echo htmlspecialchars($produit['thumbnail']); ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-cart-plus"></i> Ajouter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>