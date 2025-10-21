<?php
# Handles reading/writing data from JSON files
class InventoryModel{
    private $productsFile;
    private $orderFile;

    #set file paths for product and order JSON data 
    public function __construct(){
        $this->productsFile = __DIR__ . '/../data/products.json';
        $this->orderFile= __DIR__ . '/../data/orders.json';
    }

    #get all products
    public function getAllProducts(){
        #load products.json file
        if (!file_exists($this->productsFile)) return [];
        #get the contents form the file
        $json = file_get_contents($this->productsFile);
        #Decode the json as associative array
        $data= json_decode($json,true);
        #check if array valid and return it, otherwise return empty array
        return is_array($data)? $data : [];
    }

    # Save all products back to products.json
    # to save updates to the product quantity
    public function saveAllProducts(array $products){
        # add contents to the select json file.
        #encode the data in json format
        file_put_contents($this->productsFile,
         json_encode($products,JSON_PRETTY_PRINT));
    }

    # get all Orders
    public function getAllOrders(){
        #return the file otherwise return empty array
        if(!file_exists($this->orderFile)) return [];
        #get the contents form the file
        $json=file_get_contents($this->orderFile);
        #Decode the json as associative array
        $data=json_decode($json,true);
        #check if array valid and return it, otherwise return empty array
        return is_array($data)? $data:[];
    }

    # find and return one product by ID, return null if not found
    public function getProductById(int $id){
        #loop over the product file
        foreach($this->getAllProducts() as $product){
            if(((int)$product['ID'] ?? 0) == $id){
                return $product;
            }
        }
        return null;
    }

    # Decrease product quantity when user add orders
    # Returns true if success, false if not enough stock or not found.
    public function decrementProduct(int $id, int $qty){
        #get all products
        $products = $this->getAllProducts();
        #loop over all the products
        foreach($products as &$product){
            #check if the current product matches the given product ID
            if((int)$product['ID'] == $id){
                $available=(int)($product['quantity'] ?? 0);
                # If stock less than requested return fail
                if($available < $qty){
                    return [
                    'status'  => 'not-available',
                    'product' => $product['name']
                    ];
                }

                # Subtract requested quantity from available
                $product['quantity'] = $available - $qty;

                #save updated products list
                $this->saveAllProducts($products);
                #return success 
                return [
                    'status'  => 'Success',
                    'product' => $product['name'],
                ];

            }
        }
        #return not founnd 
        return [
                    'status'  => 'not-found',
                    'product' => null,
                ];
    }

    public function incrementProduct(int $id, int $qty){
        #get all products
        $products = $this->getAllProducts();
        $foundid =null;

        #loop over the product and get id 
        foreach($products as $i=> $product){
            if((int)$product['ID'] == $id){
                $foundid= $i;
                break;
            }
        }

        if($foundid==null){
            return ['status' => 'not-found', 'product' => null];
        }
        
        #increment quantity safely
        $current =(int)($products[$foundid]['quantity'] ?? 0);
        $products[$foundid]['quantity'] = $current + max(0, (int)$qty);
        
        #save file
        $this->saveAllProducts($products);
        return [
        'status'  => 'success',
        'product' => (string)($products[$foundid]['name'] ?? ''),
    ];


    }





}

?>