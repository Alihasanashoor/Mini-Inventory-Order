
<div class="table-wrap">
  <table>
    <tr>
      <th>Name</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>img</th>
      <th>Add</th>
    </tr>

    <?php if (!empty($products) && is_array($products)): ?>
        <?php foreach ($products as $p): ?>
      <tr>
        <!--display products information -->
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['price']) ?></td>
        <td><?= (int)$p['quantity'] ?></td>
        <td>
        <img 
            src="/mini-Inventory-Order/uploads/<?= htmlspecialchars($p['image'] ?? 'no-image-icon.png') ?>"
            alt="<?= htmlspecialchars($p['name']) ?>" 
            class="product-img"></td>
        <td>
        <!--button to add product-->
            <form method="POST" action="">
                <input type="hidden" name="product_id" value= "<?= (int)$p['ID'] ?>">
                <button type="submit" class="add-button" <?= (int)$p['quantity'] <= 0 ? 'disabled' : '' ?>>
                    <?= (int)$p['quantity'] <= 0 ? 'Out of stock' : '+' ?>
            </button>
            </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php else: ?>
        <tr><td>No products found.</td></tr>
    <?php endif;?>
  </table>
    </div>
      
    <!--button to see orders-->
    <div class="button-container">
    <form method="POST" action="/mini-Inventory-Order/view/see_orders.php">
        <input type="hidden" name="view_orders">
        <button type="submit"  class="btn">See Orders</button>
    </form>
</div>



