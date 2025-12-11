<?php
  require 'C:/xampp/htdocs/Ecommerce/config/database.php';
  require 'C:/xampp/htdocs/Ecommerce/config/config.php';
  $db = new Database();
  $conn = $db->conectar();
  
  $productos = isset($_SESSION['carrito']['productos']) ? $_SESSION['carrito']['productos'] : null;
  $lista_carrito = array();
  if($productos != null){
    foreach($productos as $clave => $cantidad){
      $sql = $conn->prepare("SELECT id, nombre, precio, descuento, $cantidad AS cantidad   FROM productos WHERE id=? AND activo=1");
      $sql->execute([$clave]);
      $lista_carrito[] = $sql->fetch(PDO::FETCH_ASSOC);
      
    }
  }else{
    header("Location: index.php");
    exit;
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
        <button href="carrito.php" class="btn btn-dark">
            <img src="images/productos/0/basket.png" style="width: 60px; height: 60px;">  
            <span id="num_cart" class="badge bg-secondary" ><?php echo $num_cart; ?></span>
        </button>
    </div>
  </div>
</header>

<main>
    <div class="container">
        <div class="row">
            <div class="col-6">   
                <h4>Detalles de pago</h4>
                <div id="paypal-button-container"></div>
            </div>
            <div class="col-6">
        <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th>Subtotal</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  if ($lista_carrito == null){
                    echo '<tr><td colspan="5" class="text-center"><b>Lista Vacia</b></td></tr>';
                  }else{
                    $total = 0;
                    foreach($lista_carrito as $producto){
                      $_id = $producto['id'];
                      $nombre = $producto['nombre'];
                      $precio = $producto['precio'];
                      $descuento = $producto['descuento'];
                      $cantidad = $producto['cantidad'];
                      $precio_desc = $precio -(($precio *  $descuento) / 100 );
                      $subtotal = $cantidad * $precio_desc;
                      $total += $subtotal;
                  ?>
                    <tr>
                      <td><b><?php echo $nombre; ?></b></td>
                      <td>
                        <div id="subtotal_<?php echo $_id; ?>" name="subtotal[]"><?php echo MONEDA . number_format($subtotal, 2, '.', ','); ?></div>
                      </td>
                    </tr>

                  <?php } ?>
                  <tr>
                      <td colspan="2">
                        <p class="h3 text-end" id="total"><?php echo MONEDA . number_format($total, 2, '.', ',');  ?></p>
                      </td>

                  </tr>
              </tbody>
              <?php } ?>
            </table>
        </div>
        
            </div>
        </div>
    </div>  
</main>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" 
        crossorigin="anonymous">
</script>

<script src="https://www.paypal.com/sdk/js?client-id=<?php echo CLIENT_ID; ?>&currency=<?php echo CURRENCY; ?>"></script>

<script>
        paypal.Buttons({
            style:{
                color: 'blue',
                shape: 'pill',
                label: 'pay'
            },
            createOrder: function(data, actions){
                return actions.order.create({
                    purchase_units: [{
                        amount:{
                            value: <?php echo $total; ?>
                        }
                    }]
                });
            },
            onApprove: function(data, actions){
                let URL = 'clases/captura.php'
                actions.order.capture().then(function(detalles){
                    console.log(detalles); 
                     

                    return fetch(URL, {
                        method:'post',
                        headers: {
                            'content-type': 'application/json'
                        },
                        body: JSON.stringify({
                            detalles: detalles
                        })
                    }).then(function(response){
                      window.location.href="completado.php?key=" + detalles['id']; //$datos['detalles']['id'];
                    })
                    
                });
            },

            onCancel: function(data){
                alert("Pago cancelado")
                console.log(data);
            }  
        }).render('#paypal-button-container');    
    </script>

</body>
</html>  