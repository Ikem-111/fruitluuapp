<?php
    require_once "Db.php";

    class Admin extends Db
    {
        private $conn ;

        public function __construct(){
            $this->conn = $this->connect();
        }

       public function admin_login($username,$password){
            try{
                 $sql = "SELECT * FROM admin WHERE admin_email=? AND admin_pass=? LIMIT 1" ;
                 $stmt = $this->conn->prepare($sql);
                 $stmt->execute([$username,$password]);
                 $data = $stmt->fetch(PDO::FETCH_ASSOC);

                 if($data){ //username and password are correct
                        return $data['admin_id'];
                 }else{//invalid credentials
                    return false;
                 }
                 return $data;

            }catch(PDOException $e){
                echo $e->getMessage();
                return false;

            }
           
       }
       public function update_product($id, $name, $price, $status, $pix = null) {
    try {
        if ($pix) {
            // If a new image is uploaded, update image as well
            $sql = "UPDATE product SET product_name = ?, product_price = ?, product_status = ?, product_pix = ? WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$name, $price, $status, $pix, $id]);
        } else {
            // If image is not being changed
            $sql = "UPDATE product SET product_name = ?, product_price = ?, product_status = ? WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$name, $price, $status, $id]);
        }

        $_SESSION["adminsuccess"] = "Product Updated Successfully";
        return true;

    } catch (PDOException $e) {
        $_SESSION["adminerror"] = "Error Updating Product: " . $e->getMessage();
        return false;
    }
}
public function fetch_all_customers() {
    try {
        $sql = "SELECT * FROM customer ORDER BY cust_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $customers;

    } catch (PDOException $e) {
        // You can uncomment this for debugging
        // echo $e->getMessage();
        return false;
    }
}


      
       

       public function logout(){
            unset($_SESSION['adminonline']);
            session_unset();
            session_destroy();
            
       }

       public function fetch_admin_details($admin_id){
            try{
                $sql = "SELECT * FROM admin WHERE admin_id=?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$admin_id]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return $data; //call this method at the top of dashboard.php, assign it to a variable $deets
            }catch(PDOException $e){
                echo $e->getMessage();
                return false;
            }
       }

        public function insert_product($name,$price,$pix,$status,$product_desc){;
       try{
        $sql = "INSERT INTO product(product_name,product_price,product_pix,product_status,product_desc) VALUES(?,?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$name,$price,$pix,$status,$product_desc]);
        $id = $this->conn->lastInsertId();
        if($id){
            return $id;
        }else{
            $_SESSION['adminerror'] = "Invalid Parameter Detected";
            return false;
        }

       }catch(PDOException $e){
            $msg = $e->getMessage();
            $_SESSION['adminerror'] = "Database Error. $msg";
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
   public function delete_product($id) {
    try {
        // First delete from order_details where this product_id is referenced
        $sql1 = "DELETE FROM order_details WHERE details_productid = ?";
        $stmt1 = $this->conn->prepare($sql1);
        $stmt1->execute([$id]);

        // Now you can safely delete from product table
        $sql2 = "DELETE FROM product WHERE product_id = ?";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->execute([$id]);

        $_SESSION["adminsuccess"] = "Product Deleted Successfully";
        return true;

    } catch (PDOException $e) {
        $_SESSION["adminerror"] = "Error Deleting Product: " . $e->getMessage();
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
        public function get_product_by_id($id) {
    try {
        $sql = "SELECT * FROM product WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        return $product ?: false; // Return false if no product found
    } catch (PDOException $e) {
        // You can log error if needed
        return false;
    }
}


        public function get_orders(){
        try{  $sql = "SELECT 
                order_id,
                order_totalamt,
                order_date,
                cust_fname,
                cust_email
            FROM orders
            JOIN customer ON orders.order_custid = customer.cust_id
            ORDER BY order_date DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
    $orders = [];  // fallback to empty array to avoid null foreach
}




}
public function count_customers() {
    try {
        $sql = "SELECT COUNT(*) as total_customers FROM customer";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data['total_customers'];
    } catch (PDOException $e) {
        return 0;
    }
}




    }
      


      

    





