<section class="produits-entete">
    <div class="fil"><a href="/">Accueil</a> &nbsp;/&nbsp; <span>Produits</span></div>

    <div class="produits-titre">
        <h1>Tous nos <em>produits.</em></h1>
        <p>Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
    </div>

    <div class="onglets">
        <a href="/produits" class="<?php if ($active === null) {
                                        echo 'actif';
                                    } ?>">Tout</a>
        <?php foreach ($categories as $categorie) { ?>
            <a href="/categorie/<?= (int) $categorie['id'] ?>" class="<?php if ($active === (int) $categorie['id']) {
                                                                            echo 'actif';
                                                                        } ?>">
                <?= htmlspecialchars($categorie['nom']) ?>
            </a>
        <?php } ?>
    </div>
</section>

<section class="produits-liste">
    <div class="grille">
        <?php foreach ($produits as $produit) { ?>
            <a class="carte" href="/produit/<?= (int) $produit['id'] ?>">
                <img src="/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
                <span class="carte-ligne">
                    <span class="carte-nom"><?= htmlspecialchars($produit['nom']) ?></span>
                    <span class="carte-prix">$<?= number_format($produit['prix'], 2, '.', '') ?></span>
                </span>
            </a>
        <?php } ?>
    </div>
</section>