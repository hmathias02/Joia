<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Criar contato</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="create"> 
      <div class="form-group">
        <label for="name">Nome do contato:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Digite o nome" required>
      </div>
      <div class="form-group">
        <label for="Descricao">descricao do produto:</label>
        <input type="text" class="form-control" id="descricao" name="descricao" placeholder="Anel" required>
      </div>
      <div class="form-group">
        <label for="qualidade">Observações:</label>
        <textarea type="text" class="form-control" id="qualidade" name="qualidade" placeholder="Alta" rows="3"></textarea>
      </div>
      <div class="form-group">
        <label for="PrazoGarantia">Observações:</label>
        <textarea type="int" class="form-control" id="PrazoGarantia" name="PrazoGarantia" placeholder="dois anos" rows="3"></textarea>
      </div>
      <div class="form-group">
        <label for="observations">Observações:</label>
        <textarea type="text" class="form-control" id="certificado" name="certificado" placeholder="do bom!" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
