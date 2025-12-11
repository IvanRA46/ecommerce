<?php
  require 'C:/xampp/htdocs/Ecommerce/config/database.php';
  require 'C:/xampp/htdocs/Ecommerce/config/config.php';
  $db = new Database();
  $conn = $db->conectar();
  $id = isset($_GET['id']) ? $_GET['id'] : '';
  $token = isset($_GET['token']) ? $_GET['token'] : '';
  if($id == '' || $token == ''){
    echo 'Error al procesar la peticion';
    exit;
  }else{
    $token_tmp = hash_hmac('sha1', $id, KEY_TOKEN);
    if($token == $token_tmp){
        $sql = $conn->prepare("SELECT count(id) FROM productos WHERE id=? AND activo=1");
        $sql->execute([$id]);
        if($sql->fetchColumn() > 0){
            $sql = $conn->prepare("SELECT nombre, descripcion, precio, descuento FROM productos WHERE id=? AND activo=1 LIMIT 1");
            $sql->execute([$id]);
            $row = $sql->fetch(PDO::FETCH_ASSOC);
            $precio = $row['precio'];
            $descripcion = $row['descripcion'];
            $nombre = $row['nombre'];
            $descuento = $row['descuento'];
            $precio_desc = $precio - (($precio * $descuento) / 100);
            $dir_images = 'images/productos/'.$id.'/';
            $rutaImg = $dir_images . 'principal.jpg';
            if(!file_exists($rutaImg)){
                $rutaImg = 'images/no-photo.jpg';
            }
            $imageness = array();
            $dir = dir($dir_images);
            while(($archivo = $dir->read()) !=false ){
                if($archivo != 'principal.jpg' && (strpos($archivo, 'jpg') || strpos($archivo, 'jpeg' ))){
                    $imagenes[] = $dir_images . $archivo;
                }
            }
            $dir->close();
        }
        
    }else{
        echo 'Error al procesar la peticion';
        exit;
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" 
    crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header data-bs-theme="dark">
  <div class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a href="index.php" class="navbar-brand">
        <strong>MusicStore</strong>
        <img src="images/productos/0/music.png" style="witdh: 25px; height: 25px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHeader" aria-controls="navbarHeader" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarHeader">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a href="#" class="nav-link active">Catálogo</a>
            </li>
            <li>
            <a href="#" class="nav-link">Contacto</a>   
            </li>
        </ul>
        <a href="checkout.php">
            <button  class="btn btn-dark">
                <img src="images/productos/0/basket.png" style="width: 60px; height: 60px;">  
                <span id="num_cart" class="badge bg-secondary" ><?php echo $num_cart; ?></span>
            </button>
        </a>
    </div>
  </div>
</header>

<main>
    <div class="container">
        <div class="row">
            <div class="col-md-6 order-md-1">
            <div id="carouselImages" class="carousel slide" data-bs-ride="caraousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="<?php echo $rutaImg; ?>" style="witdh: 650px; height: 650px;" class="d-block w-100">
                    </div>
                    
                        <?php foreach($imagenes as $img){ ?>
                            <div class="carousel-item">
                                <img src="<?php echo $img; ?>" style="witdh: 650px; height: 650px;" class="d-block w-100">
                            </div>
                        <?php } ?>
                        
                    </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselImages" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                 </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselImages" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                 </button>
            </div>

            </div>
            <div class="col-md-6 order-md-2">
                <h2><?php echo $nombre; ?></h2>
                <?php if($descuento > 0) {  ?>
                    <p><del><?php echo MONEDA . number_format($precio,2,'.','.'); ?></del></p>
                    <h2>
                        <?php echo MONEDA . number_format($precio_desc,2,'.','.'); ?>
                        <small class="text-success"><?php echo $descuento; ?>% descuento</small>
                    </h2>
                    <?php }else{ ?>
                    <h2><?php echo MONEDA . number_format($precio,2,'.','.'); ?></h2>
                    <?php } ?>
                <p class="lead">
                    <?php echo $descripcion; ?>
                </p>
                <div class="d-grid gap-3 col-10 mx-auto">
                    <button class="btn btn-dark" type="button">Comprar ahora</button>
                    <button class="btn btn-secondary" type="button" onclick="addProducto(<?php echo $id; ?>, '<?php echo $token_tmp; ?>')">Agregar al carrito</button>
                </div>
            </div>
        </div>
    </div>  
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" 
        crossorigin="anonymous"></script>

        <script>
            function addProducto(id, token){
                let url='clases/carrito.php'
                let formData = new FormData()
                formData.append('id', id)
                formData.append('token', token)
                fetch(url,{
                    method: 'POST',
                    body: formData,
                    mode: 'cors' 
                }).then(response => response.json())
                .then(data=>{
                    if(data.ok){
                        let elemento = document.getElementById("num_cart")
                        elemento.innerHTML = data.numero
                    }
                })
            }

        </script>

</body>
</html>