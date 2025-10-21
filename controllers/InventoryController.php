<?php
require_once __DIR__ . '/../models/InventoryModel.php';
# This controller manages adding products to an order,
# updating stock in products.json, and saving orders to orders.json.
# It connects to your InventoryModel (for reading/writing JSON data).
class InventoryController{
    private $model;
    private $orderFile=__DIR__ . '/../data/orders.json';

    #Receives a model instance
    public function __construct($model){
        $this->model=$model;
    }

    # handel the process of adding user order
    # It validates stock, updates quantities, stores data in session,
    # and saves the order to the orders.json file.
    public function addToOrder($productId, $quantity){
        # Create a session "order" array if it doesn’t exist yet.
        
        if(!isset($_SESSION['order'])){
            $_SESSION['order']=[];
        }

        # If product ID doesn’t exist → return an error message
        $product= $this->model->getProductById($productId);
        if(!$product){
            $this->formatMessage('error', 'product not found');
        }

    

        # Add product to the current session order
        $_SESSION['order'][] = [
            'ID'        =>$product['ID'],
            'name'       => $product['name'],
            'quantity'   => $quantity,
            'price'      => $product['price'],
        ];

        # Update the products file by reducing stock
        # This will modify products.json via the model.
        $this->model->decrementProduct($productId, $quantity);
        $this->saveTofile($_SESSION['order']);
        $_SESSION['order'] = [];
        return $this->formatMessage('success', "{$product['name']} added");
}

    #delete a specific order
    public function DeleteOrder(int $orderId) {
        #Load all existing orders from the JSON file
        $orders = file_exists($this->orderFile)
            ? (json_decode(file_get_contents($this->orderFile), true) ?: [])
            : [];

        #find the index of the order to delete
        $idx = null;
        foreach ($orders as $i => $o) {
            if ((int)($o['ID'] ?? 0) === $orderId) {
                $idx = $i; break; 
            }
        }
    

    #restore stock (+1 per item)
    $order = $orders[$idx];
    if (!empty($order['items']) && is_array($order['items'])) {
        foreach ($order['items'] as $it) {
            $pid = (int)($it['ID'] ?? 0);
            if ($pid > 0) {
                $this->model->incrementProduct($pid, 1);
            }
        }
    }

    #remove the order from array
    array_splice($orders, $idx, 1);
    #update list of orders back to json file
    file_put_contents($this->orderFile, json_encode($orders, JSON_PRETTY_PRINT), LOCK_EX);

    return true;
}
    #save updated orders.json
    
    public function saveTofile($order){
        $orders=[];
        #Read any existing orders from file
        if(file_exists($this->orderFile)){
            $content= file_get_contents($this->orderFile);
            $orders=json_decode($content, true) ?: [];
        }

        #Prepare only name and price from each item  
        $cleanItems=[];
        foreach($order as $item){
            $cleanItems[]=[
                'ID' => $item['ID'],
                'name' => $item['name'],
                'price'=> $item['price'],
                
            ];
        }
        # Add the new order
        $orders[]=[
            'order_id' => uniqid('ORD-'),
            'items'    => $cleanItems,
            'created_at' => date('Y-m-d H:i:s')
        ];

        #Save updated order list back to orders.json
        file_put_contents($this->orderFile,
         json_encode($orders, JSON_PRETTY_PRINT));

    }


    public function handelRequest(){
        #handle form submissions
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $productId= $_POST['product_id'] ?? null;
            $quantity=1;

            # If both inputs valid
            if($productId && $quantity > 0){
              return $this->addToOrder($productId, $quantity);  
            }
            return $this->formatMessage('error', 'Invalid input');

        }
    }

    # Returns a structured array used for displaying messages to the user.
    private function formatMessage($type, $message){
        return [
            'type'    => $type,     # 'success' or 'error'
            'message' => $message   # text message to display
        ];
    }




}








?>