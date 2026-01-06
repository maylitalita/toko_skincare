<?php
require_once 'koneksi.php';

// ⚠️ SECURITY FIX: Prepared statement
$stmt = mysqli_prepare($koneksi, "SELECT * FROM brand ORDER BY nama_brand ASC");
mysqli_stmt_execute($stmt);
$brand = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Brands - Glowy Skincare</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: #fafafa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .page-hero {
            background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
            margin-bottom: 50px;
        }
        
        .page-hero h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .page-hero p {
            font-size: 1.1rem;
            opacity: 0.95;
        }
        
        .brand-card {
            background: white;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
        }
        
        .brand-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(233, 30, 99, 0.2);
            border-color: #e91e63;
        }
        
        .brand-logo-wrapper {
            width: 100%;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            padding: 10px;
            background: #fafafa;
            border-radius: 12px;
            transition: background 0.3s ease;
        }
        
        .brand-card:hover .brand-logo-wrapper {
            background: #fff5f8;
        }
        
        .brand-logo-wrapper img {
            max-height: 80px;
            max-width: 100%;
            object-fit: contain;
        }
        
        .brand-name {
            font-weight: 600;
            font-size: 1rem;
            color: #333;
            margin-bottom: 8px;
        }
        
        .brand-arrow {
            color: #e91e63;
            font-size: 1.2rem;
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .brand-card:hover .brand-arrow {
            opacity: 1;
            transform: translateX(5px);
        }
        
        .search-box {
            max-width: 500px;
            margin: 0 auto 40px;
            position: relative;
        }
        
        .search-box input {
            border-radius: 50px;
            padding: 14px 50px 14px 24px;
            border: 2px solid #e0e0e0;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
            outline: none;
        }
        
        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.2rem;
        }
        
        .stats-section {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }
        
        .stat-item {
            text-align: center;
            padding: 15px;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #e91e63;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .page-hero h1 {
                font-size: 2rem;
            }
            
            .brand-card {
                padding: 20px 15px;
            }
            
            .brand-logo-wrapper {
                height: 80px;
            }
            
            .brand-logo-wrapper img {
                max-height: 60px;
            }
        }
    </style>
</head>
<body>

<!-- INCLUDE HEADER -->
<?php include "header.php"; ?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <h1>🏆 Our Trusted Brands</h1>
        <p>Koleksi brand terpercaya untuk kecantikanmu</p>
    </div>
</div>

<div class="container pb-5">
    
    <!-- STATS SECTION -->
    <div class="stats-section">
        <div class="row">
            <div class="col-md-4 stat-item">
                <div class="stat-number"><?= mysqli_num_rows($brand); ?>+</div>
                <div class="stat-label">Premium Brands</div>
            </div>
            <div class="col-md-4 stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Original Products</div>
            </div>
            <div class="col-md-4 stat-item">
                <div class="stat-number">⭐ 4.8</div>
                <div class="stat-label">Average Rating</div>
            </div>
        </div>
    </div>
    
    <!-- SEARCH BOX -->
    <div class="search-box">
        <input type="text" 
               class="form-control" 
               id="brandSearch" 
               placeholder="Cari brand favoritmu..."
               onkeyup="filterBrands()">
        <span class="search-icon">🔍</span>
    </div>

    <!-- BRANDS GRID -->
    <div class="row g-4" id="brandGrid">
        
        <?php 
        if(mysqli_num_rows($brand) > 0) {
            while($b = mysqli_fetch_assoc($brand)) { 
        ?>
            <div class="col-6 col-md-4 col-lg-3 brand-item" data-name="<?= strtolower(htmlspecialchars($b['nama_brand'])); ?>">
                <a href="brand_detail.php?id=<?= $b['id_brand']; ?>" class="brand-card">
                    <div class="brand-logo-wrapper">
                        <img src="image/<?= htmlspecialchars($b['logo_brand']); ?>" 
                             alt="<?= htmlspecialchars($b['nama_brand']); ?>">
                    </div>
                    <div class="brand-name">
                        <?= htmlspecialchars($b['nama_brand']); ?>
                    </div>
                    <div class="brand-arrow">→</div>
                </a>
            </div>
        <?php 
            }
        } else {
        ?>
            <div class="col-12 text-center py-5">
                <div style="font-size: 4rem;">🏷️</div>
                <h4 class="text-muted mt-3">Belum ada brand tersedia</h4>
            </div>
        <?php } ?>
        
    </div>
    
    <!-- NO RESULTS MESSAGE -->
    <div id="noResults" class="text-center py-5" style="display: none;">
        <div style="font-size: 4rem;">🔍</div>
        <h4 class="text-muted mt-3">Brand tidak ditemukan</h4>
        <p class="text-muted">Coba kata kunci yang berbeda</p>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Search Filter Script -->
<script>
function filterBrands() {
    const input = document.getElementById('brandSearch').value.toLowerCase();
    const items = document.querySelectorAll('.brand-item');
    let visibleCount = 0;
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        if (name.includes(input)) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show/hide no results message
    const noResults = document.getElementById('noResults');
    if (visibleCount === 0 && input !== '') {
        noResults.style.display = 'block';
    } else {
        noResults.style.display = 'none';
    }
}
</script>

</body>
</html>