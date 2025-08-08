 <?Php
 require_once"Db.php";

 class Customer extends Db
 {
private $conn;

public function __construct(){
    $this->conn=$this->connect();
}

//to  confirm if the email already exist
public function fetch_email($em){
       
    $sql="SELECT * FROM customer WHERE cust_email=?";
    $stmt=$this->conn->prepare($sql);
    $stmt->execute([$em]);
    $data=$stmt->fetch(PDO::FETCH_ASSOC);
    if($data){
        return true;
    }else{
        return false;
    }



}

public function login_customer($email, $password) {
    try {
        $sql = "SELECT * FROM customer WHERE cust_email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['cust_password'])) {
            return $user; //  Login successful
        } else {
            return false; // Wrong password or email
        }

    } catch (PDOException $e) {
        $_SESSION['custerror'] = "Database Error: " . $e->getMessage();
        return false;
    }
}

 public function add_to_cart($cust_id, $product_id, $quantity = 1){
    try {
        $sql = "SELECT cart_id, cart_quantity FROM cart WHERE cart_custid = ? AND cart_productid = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$cust_id, $product_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row){
            $newQuantity = $row['cart_quantity'] + $quantity;
            $updateSql = "UPDATE cart SET cart_quantity = ? WHERE cart_id = ?";
            $updateStmt = $this->conn->prepare($updateSql);
            $updateStmt->execute([$newQuantity, $row['cart_id']]);
        } else {
            $insertSql = "INSERT INTO cart (cart_productid, cart_custid, cart_quantity) VALUES (?, ?, ?)";
            $insertStmt = $this->conn->prepare($insertSql);
            $insertStmt->execute([$product_id, $cust_id, $quantity]);
        }

        return true;
    } catch (PDOException $e) {
        return false;
    }
}


    public function empty_cart($cust_id){
                $sql = "DELETE   FROM cart WHERE cart_custid=?";
                $stmt = $this->conn->prepare($sql);
              $res=$stmt->execute([$cust_id]);
              return $res;
        


    }




 public function check_item($product_id, $cust_id){
    try {
        $sql = "SELECT * FROM cart WHERE cart_productid=? AND cart_custid=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$product_id, $cust_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data; // Will return false if item is not found.
    } catch(PDOException $e){
        return false;
    }
}

        public function get_my_cart($cust_id){
    try {
        $sql = "SELECT 
                    cart.cart_id,
                    cart.cart_quantity,
                    product.product_id,
                    product.product_name,
                    product.product_price,
                    product.product_pix
                FROM cart 
                JOIN product ON cart.cart_productid = product.product_id 
                WHERE cart.cart_custid = ?";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$cust_id]);
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $records;

    } catch(PDOException $e) {
        return false;
    }
}
public function update_profile($cust_id, $fullname, $email, $dp = null) {
    try {
        if ($dp) {
            $sql = "UPDATE customer SET cust_fname = ?, cust_email = ?, cust_dp = ? WHERE cust_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$fullname, $email, $dp, $cust_id]);
        } else {
            $sql = "UPDATE customer SET cust_fname = ?, cust_email = ? WHERE cust_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$fullname, $email, $cust_id]);
        }
        return true;
    } catch (PDOException $e) {
        return false;
    }
}


      



        public function get_customer($cust_id){
            try{
                $sql = "SELECT * FROM customer WHERE cust_id=?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$cust_id]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return $data;
            }catch(PDOException $e){
                // $e->getMessage(); die();
                return false;
            }
        }

        public function logout(){
            unset($_SESSION['custonline']);
            unset($_SESSION);
            session_destroy();
        }
          public function get_order($orderid){
            try {
                $sql = "SELECT * FROM orders WHERE order_id=?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$orderid]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return $data;
            } catch (PDOException $e) {
                // echo $e->getMessage();
                return false;
            }
        }


        public function insert_payment($orderid,$guestid,$payref){
            $deets = $this->get_order($orderid);
            $amt = 0;
            if ($deets) {
                $amt = $deets['order_totalamt'];
            }
            
            try{
                $sql = "INSERT INTO payment (pay_orderid,pay_guestid,pay_amt,pay_ref) VALUES (?,?,?,?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$orderid,$guestid,$amt,$payref]);
                $payid = $this->conn->lastInsertId();
                return $payid;
            }catch(PDOException $e){
                // echo $e->getMessage();
                return false;
            }
        }




public function insert_customer($fn, $em, $pass){
   try {
       $sql = "INSERT INTO customer (cust_fname, cust_email, cust_password) VALUES (?, ?, ?)";
       $stmt = $this->conn->prepare($sql);

       $hashed = password_hash($pass, PASSWORD_DEFAULT);

       $stmt->execute([$fn, $em, $hashed]);
       $result = $this->conn->lastInsertId();

       if ($result) {
           return true; 
       } else {
           $_SESSION['adminerror'] = "Insert failed";
           return false;
       }

   } catch(PDOException $e) {
       $_SESSION['adminerror'] = "Database Error: " . $e->getMessage(); 
       return false;
   }
}
   public function fetch_active_product(){
                 try{
                $sql = "SELECT * FROM product WHERE product_status='1'";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute();
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $data;
            }catch(PDOException $e){
                // echo $e->getMessage();
                return false;
            }
        }

        
    public function fetch_product(){
        try{
            $sql="SELECT * FROM product ";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;


        }catch(PDOException $e){
           echo $e->getMessage();
                return false;

        }
    }
    public function update_phone_after_payment($cust_id, $phone) {
        try {
            $sql = "UPDATE customer SET cust_phone = ? WHERE cust_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$phone, $cust_id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
    public function update_customer_address($cust_id, $address) {
    $sql = "UPDATE customer SET cust_address = ? WHERE cust_id = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$address, $cust_id]);
}



       // a method that accepts customer details and update it in the db
        public function update_customer_detail($cid, $cfn, $cem , $cdp){
            $sql = "UPDATE customer SET cust_fname=?, cust_email=?, cust_dp=?  WHERE cust_id=?";
            $stmt = $this->conn->prepare($sql);
            $res = $stmt->execute([$cfn, $cem, $cdp, $cid]);
            return $res;
        }
     public function move_uploaded_file($cust_dp,$cust_id){
        // Save the file path into DB
        $sql = "UPDATE customer SET cust_dp = ? WHERE cust_id = ?";
        $stmt = $this->conn->prepare($sql);
       $res= $stmt->execute([$cust_dp, $cust_id]);
       return $res;
     }

   public function search($searchTerm){
    $sql = "SELECT * FROM product WHERE product_name LIKE ?";
    $stmt = $this->conn->prepare($sql);
    $searchPattern = "%" . $searchTerm . "%";
    $stmt->execute([$searchPattern]);

    // Fetch Results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $results;
}

public function create_my_order($cust_id){
    try {
        // Fetch cart items
        $carts = $this->get_my_cart($cust_id);

        if (empty($carts)) {
            return false; // No items in cart, can't create order
        }

        // Insert into orders table with totalamt = 0 for now
        $sql = "INSERT INTO orders(order_custid, order_totalamt) VALUES (?, ?)";
        $stmt1 = $this->conn->prepare($sql);
        $stmt1->execute([$cust_id, 0]);

        $orderid = $this->conn->lastInsertId();

        $total = 0;

        foreach ($carts as $c) {
            $product_id = $c['product_id'];
            $amount_per_unit = $c['product_price'];
            $quantity = $c['cart_quantity'];
            $subtotal = $amount_per_unit * $quantity;

            // Insert into order_details table
            $sql2 = "INSERT INTO order_details(details_orderid, details_productid, details_amount, details_quantity) VALUES (?, ?, ?, ?)";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->execute([$orderid, $product_id, $subtotal, $quantity]);

            $total += $subtotal;
        }

        // Update total amount in orders table
        $sql3 = "UPDATE orders SET order_totalamt = ? WHERE order_id = ?";
        $stmt3 = $this->conn->prepare($sql3);
        $stmt3->execute([$total, $orderid]);

        return $orderid;

    } catch(PDOException $e) {
        // echo $e->getMessage(); // Uncomment if you want to debug DB errors
        return false;
    }
}

public function get_locations() {
    $sql = "SELECT * FROM locations";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    
// Add the missing update_contact method
public function update_contact($cust_id, $contact) {
    try {
        $sql = "UPDATE customer SET cust_phone = ? WHERE cust_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$contact, $cust_id]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

}

          
     
            

















    
 

 
 
 
?>