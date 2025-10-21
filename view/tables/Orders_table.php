<div class="table-wrap">
    <table>
        <tr>
            <th>Order ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>created date</th>
            <th>Delete</th>
        </tr>

        <?php
        $totalItems=0;
        $totalAmount=0;
        if(!empty($Orders) && is_array($Orders)): ?>
            <?php foreach($Orders as $O): 
                #calculate totlas for one order
                if(!empty($O['items']) && is_array($O['items'])){
                    foreach($O['items'] as $item){
                        $totalItems++;
                        //convert to number
                        $priceNum= floatval(str_replace(' BD', '',$item['price'] ?? '0'));
                        $totalAmount+=$priceNum;
                    }
                }
                ?>
            <tr>
                <!--display order id otherwise N/A-->
                <td><?= htmlspecialchars($O['order_id'] ?? 'N/A') ?></td>
                
                <td>
                    <!--display name otherwise empty row-->
                    <?php if(!empty($O['items'] && is_array($O['items']))):?>
                    <?php foreach($O['items'] as $item):?>
                        <?=htmlspecialchars($item['name'] ?? '') ?>
                    <?php endforeach; ?>
                    <?php else: ?>
                        No items
                    <?php endif; ?>
                </td>
                <td>
                    <!--display price otherwise empty row-->
                    <?php if(!empty($O['items'] && is_array($O['items']))):?>
                    <?php foreach($O['items'] as $item):?>
                        <?=htmlspecialchars($item['price'] ?? '') ?>
                    <?php endforeach; ?>
                    <?php else: ?>
                        No items
                    <?php endif; ?>
                </td>
                <td>
                    <!--display time otherwise N/A-->
                    <?= htmlspecialchars($O['created_at'] ?? 'N/A')?></td>
                <td>
                    <?php if(!empty($O['items'] && is_array($O['items']))):?>
                    <?php foreach($O['items'] as $item):?>
                        <!--button to drop product-->
                        <form method="POST" action="">
                        <input type="hidden" name="product_id" value= "<?= (int)$item['ID'] ?>">
                        <button type="submit" name="delete_order" class="drop-button">Delete</button>
                    </form>
                    <?php endforeach; ?>
                    <?php else: ?>
                        No items
                    <?php endif; ?>
                    
                </td>   
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <tr><td>No orders found.</td></tr>
                <?php endif;?>

            <!--summery row-->
            <tr style="font-weight:bold; background:#f0f0f0;">
                <td colspan="5" style="text-align:center;">
                    Items: <?=$totalItems?> | Total: <?=number_format($totalAmount,2)?>
                </td>
            </tr>
                
    </table>
    </div>
    
    <!--button to go see See available products-->
    <div class="button-container">
        <form method="POST" action="/mini-Inventory-Order/view/AddProducts.php">
            <input type="hidden" name="view_orders">
            <button type="submit"  class="btn">See available products</button>
        </form>
    </div>


</div>