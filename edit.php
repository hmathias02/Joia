<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Editar contato</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="edit">
      <input type="hidden" name="id" value="<?= $contact['id'] ?>">
      <div class="form-group">
        <label for="descricao">Nome da joia:</label>
        <input type="text" class="form-control" id="descricao" name="descricao" placeholder="colar" value="<?= $contact['descricao'] ?>" required>
      </div>
      <div class="form-group">
        <label for="Valor">valor:</label>
        <input type="text" class="form-control" id="valor" name="valor" placeholder="Digite o telefone" value="<?= $contact['valor'] ?>" required>
      </div>
      <div class="form-group">
        <label for="qualidade">Observações:</label>
        <textarea type="text" class="form-control" id="qualidade" name="qualidade" placeholder="Alta" rows="3"><?= $contact['qualidade'] ?></textarea>
      </div>
      <div class="form-group">
        <label for="PrazoGarantia">Observações:</label>
        <textarea type="text" class="form-control" id="PrazoGarantia" name="PrazoGrantia" placeholder="120" rows="3"><?= $contact['PrazoGarantia'] ?></textarea>
      </div>
      <div class="form-group">
        <label for="certificado">Observações:</label>
        <textarea type="text" class="form-control" id="certificado" name="certificado" placeholder="Alta" rows="3"><?= $contact['certificado'] ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
