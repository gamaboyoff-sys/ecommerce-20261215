<!-- ***** Page heading ***** -->
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($categorie['nom']) ?></h2>
                    <span><?= count($produits) ?> produit(s) dans cette catégorie</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ***** Products Area Starts ***** -->
<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= e($categorie['nom']) ?> Latest</h2>
                    <span>Découvrez tous nos produits de cette catégorie.</span>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <?php if (empty($produits)): ?>
                <div class="col-lg-12">
                    <p style="text-align:center">Aucun produit dans cette catégorie pour le moment.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($produits as $p): ?>
                <div class="col-lg-4">
                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-eye"></i></a></li>
                                    <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-star"></i></a></li>
                                    <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <a href="/produit/<?= (int) $p['id'] ?>">
                                <img src="<?= e(photo_url($p['photo'])) ?>" alt="<?= e($p['nom']) ?>">
                            </a>
                        </div>
                        <div class="down-content">
                            <h4><?= e($p['nom']) ?></h4>
                            <span>$<?= number_format((float) $p['prix'], 2, '.', '') ?></span>
                            <ul class="stars">
                                <?php for ($i = 0; $i < (int) $p['note']; $i++): ?>
                                    <li><i class="fa fa-star"></i></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
