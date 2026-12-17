<div class="annonce">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>
<header class="entete">
    <a href="/" class="logo">Hexashop</a>
    <nav class="menu">
        <a href="/">Accueil</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="/categorie/<?= $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></a>
        <?php endforeach; ?>
        <a href="/produits">Produits</a>
        <a href="#contact">Contact</a>
    </nav>
    <a href="#" class="panier">Panier (0)</a>
</header>