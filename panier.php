<?php
include 'includes/header.php';
$total_general = 0;

?>

<div class="container my-4">
    <h1 class="mb-4">Mon Panier</h1>
    
    <?php if (empty($_SESSION['panier'])) : ?>
        <div class="alert alert-info" role="alert">
            Votre panier est vide. 
            <a href="index.php" class="alert-link">Commencez vos achats ici !</a>
        </div>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="table-dark">
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['panier'] as $item) : 
                        $sous_total = $item['price'] * $item['quantite'];
                        $total_general += $sous_total;
                    ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($item['thumbnail']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;"
                                     class="rounded me-2">
                                <?php echo htmlspecialchars($item['title']); ?>
                            </td>
                            <td><?php echo number_format($item['price'], 2, ',', ' '); ?> €</td>
                            <td><?php echo (int)$item['quantite']; ?></td>
                            <td class="fw-bold"><?php echo number_format($sous_total, 2, ',', ' '); ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="3" class="text-end">Total :</th>
                        <th class="text-success h5"><?php echo number_format($total_general, 2, ',', ' '); ?> €</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Continuer les achats
            </a>
            
            <form method="POST" action="actions/vider_panier.php">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Vider le panier
                </button>
            </form>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>