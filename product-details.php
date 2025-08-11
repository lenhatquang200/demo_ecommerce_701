<?php
session_start();
// Xử lý thêm vào giỏ hàng
if (isset($_GET['add'])) {
    $add_id = (int)$_GET['add'];
    if ($add_id > 0) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$add_id])) {
            $_SESSION['cart'][$add_id]++;
        } else {
            $_SESSION['cart'][$add_id] = 1;
        }
        $_SESSION['cart_success'] = 'Đã thêm sản phẩm vào giỏ hàng!';
        // Giữ lại id sản phẩm khi reload
        header('Location: product-details.php?id=' . $add_id);
        exit;
    }
}
include 'header.php';
require_once __DIR__ . '/config/database.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo '<div class="container py-5"><div class="alert alert-danger">Không tìm thấy sản phẩm.</div></div>';
    include 'footer.php';
    exit;
}
$stmt = $pdo->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = :id');
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();
if (!$product) {
    echo '<div class="container py-5"><div class="alert alert-danger">Không tìm thấy sản phẩm.</div></div>';
    include 'footer.php';
    exit;
}
$img_stmt = $pdo->prepare('SELECT image_url FROM product_images WHERE product_id = :id');
$img_stmt->execute(['id' => $id]);
$images = $img_stmt->fetchAll();
?>
<!--end top header-->

<!--start page content-->
<div class="page-content">

  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="categories.php?id=<?= $product['category_id'] ?>"><?= htmlspecialchars($product['category_name']) ?></a></li>
          <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-12 col-xl-7">
          <div class="product-images">
            <div class="product-zoom-images">
              <div class="row row-cols-2 g-3">
                <?php if ($product['thumbnail']): ?>
                  <div class="col">
                    <div class="img-thumb-container overflow-hidden position-relative" data-fancybox="gallery" data-src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>">
                      <img src="assets/images/product-images/<?= htmlspecialchars($product['thumbnail']) ?>" class="img-fluid" alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                  </div>
                <?php endif; ?>
                <?php foreach ($images as $img): ?>
                  <div class="col">
                    <div class="img-thumb-container overflow-hidden position-relative" data-fancybox="gallery" data-src="assets/images/product-images/<?= htmlspecialchars($img['image_url']) ?>">
                      <img src="assets/images/product-images/<?= htmlspecialchars($img['image_url']) ?>" class="img-fluid" alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                  </div>
                <?php endforeach; ?>
              </div><!--end row-->
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-5">
          <div class="product-info">
            <h4 class="product-title fw-bold mb-1"><?= htmlspecialchars($product['name']) ?></h4>
            <p class="mb-0"><?= nl2br(htmlspecialchars($product['descriptions'])) ?></p>
            <hr>
            <div class="product-price d-flex align-items-center gap-3">
              <div class="h4 fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</div>
              <?php if ($product['stock'] > 0): ?>
                <span class="badge bg-success">Còn hàng: <?= $product['stock'] ?></span>
              <?php else: ?>
                <span class="badge bg-danger">Hết hàng</span>
              <?php endif; ?>
            </div>
            <p class="fw-bold mb-0 mt-1 text-success">Đã bao gồm thuế</p>
            <div class="cart-buttons mt-3">
              <div class="buttons d-flex flex-column flex-lg-row gap-3 mt-4">
                <a href="?add=<?= $product['id'] ?>&id=<?= $product['id'] ?>" class="btn btn-lg btn-dark btn-ecomm px-5 py-3 col-lg-6"><i class="bi bi-basket2 me-2"></i>Thêm vào giỏ</a>
                <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3"><i class="bi bi-suit-heart me-2"></i>Yêu thích</a>
              </div>
            </div>
            <hr class="my-3">
            <div class="product-info">
              <h6 class="fw-bold mb-3">Chi tiết sản phẩm</h6>
              <p class="mb-1">Mã sản phẩm: <?= $product['id'] ?></p>
              <p class="mb-1">Danh mục: <?= htmlspecialchars($product['category_name']) ?></p>
              <p class="mb-1">Ngày tạo: <?= $product['created_at'] ?></p>
              <p class="mb-1">Cập nhật: <?= $product['updated_at'] ?></p>
            </div>
          </div>
        </div>
      </div><!--end row-->
    </div>
  </section>
  <!--end product details-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="separator pb-3">
        <div class="line"></div>
        <h3 class="mb-0 h3 fw-bold">Similar Products</h3>
        <div class="line"></div>
      </div>
      <div class="similar-products">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 g-4">
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/best-sellar/03.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/new-arrival/02.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/best-sellar/02.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/new-arrival/04.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/new-arrival/05.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/trending-product/03.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/featured-products/05.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/trending-product/05.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/trending-product/01.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="javascript:;">
              <div class="card rounded-0">
                <img src="assets/images/trending-product/02.webp" alt="" class="card-img-top rounded-0">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title">Syndrona</h5>
                  <p class="mb-0 product-short-name">Color Printed Kurta</p>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>


        </div>
        <!--end row-->
      </div>
    </div>
  </section>
  <!--end product details-->


</div>
<!--end page content-->


<?php include 'footer.php'; ?>
<?php if (!empty($_SESSION['cart_success'])): ?>
      <script>
        toastr.success('<?= $_SESSION['cart_success'] ?>');
      </script>   
      <?php unset($_SESSION['cart_success']); ?>
<?php endif; ?>