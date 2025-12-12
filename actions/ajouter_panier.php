<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $title = isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '';
    $price = isset($_POST['price']) ? (float)$_POST['price'] : 0.0;
    $thumbnail = isset($_POST['thumbnail']) ? htmlspecialchars($_POST['thumbnail']) : '';

    if ($id > 0 && $title !== '' && $price > 0) {
        
        $produit_existe = false;
        
        foreach ($_SESSION['panier'] as &$item) { 
            if ($item['id'] === $id) {
                $item['quantite']++;
                $produit_existe = true;
                break;
            }
        }
        unset($item);

        if (!$produit_existe) {
            $_SESSION['panier'][] = [
                'id' => $id,
                'title' => $title,
                'price' => $price,
                'thumbnail' => $thumbnail,
                'quantite' => 1
            ];
        }
   
        $_SESSION['flash_message'] = "Le produit **" . $title . "** a été ajouté au panier !";
    }
}
 
$redirect_url = isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';
header('Location: ' . $redirect_url);
exit();
?>