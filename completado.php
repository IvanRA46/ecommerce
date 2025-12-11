<?php 
      require 'C:/xampp/htdocs/Ecommerce/config/database.php';
      require 'C:/xampp/htdocs/Ecommerce/config/config.php';
      $db = new Database();
      $conn = $db->conectar();

      $id_transaccion = isset($_GET['key']) ? $_GET['key'] : '0';
      $error = '';
      if($id_transaccion == ''){
        $error = 'Error al procesar la peticion';
      }else{

        $sql = $conn->prepare("SELECT count(id) FROM compra WHERE id_transaccion=? AND status=?");
        $sql->execute([$id_transaccion, 'COMPLETED']);

        if($sql->fetchColumn()>0){

            $sql = $conn->prepare("SELECT id, fecha, email, total FROM compra WHERE id_transaccion=? AND status=? LIMIT 1");
            $sql->execute([$id_transaccion, 'COMPLETED']);
            $row = $sql->fetch(PDO::FETCH_ASSOC);

            $idCompra = $row['id'];
            $total = $row['total'];
            $fecha = $row['fecha'];
            
            $sqlDet = $conn->prepare("SELECT nombre, precio, cantidad FROM detalle_compra WHERE id_compra=?");
            $sqlDet->execute([$idCompra]);
        } else{
            $error = 'Error al comprobar la compra';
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
        <?php 
            if(strlen($error)>0){
        ?>
        <div class="row">
            <div class="col">
                <h3><?php echo $error; ?></h3>
            </div>
        </div>
        <?php } else { ?>
        <div class="row">
            <div class="col">
                <b>Folio de la compra:</b><?php echo $id_transaccion; ?><br>
                <b>Fecha de commpra:</b><?php echo $fecha; ?><br>
                <b>Total:</b><?php echo MONEDA . number_format($total, 2, '.', ','); ?><br>                
            </div>
        </div> 
        
        <div class="row">
            <div class="col">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Cantidad</th>
                            <th>Total</th>
                            <th>Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row_det=$sqlDet->fetch(PDO::FETCH_ASSOC)){ 
                            $importe = $row_det['precio'] * $row_det['cantidad']; ?>
                            <tr>
                                <td><?php echo $row_det['cantidad']; ?></td>
                                <td><?php echo $row_det['nombre']; ?></td>
                                <td><?php echo $importe ?></td>
                            </tr>
                            <?php }?>
                        </tbody>    
                        </table>           
                    </div>
                </div> 
                <?php } ?>
            </div>
</main>     
</body>
</html>