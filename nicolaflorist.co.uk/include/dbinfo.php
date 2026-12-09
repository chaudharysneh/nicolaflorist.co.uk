<?php
ob_start();
date_default_timezone_set('Europe/London');

// Singleton to connect db.
class ConnectDb
{

    // Hold the class instance.
    private static $instance = null;
    private $conn;

    private $host = 'localhost';
    private $user = 'fleur_flor';
    private $pass = '@ueJBM&amp;DaMvZ';
    private $name = 'fleurdelisflorist';

    // The db connection is established in the private constructor.
    public function __construct()
    {
        $this->conn = new PDO("mysql:host={$this->host};
    dbname={$this->name}", $this->user, $this->pass,
            array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
        //return $this->conn;
    }


    public static function getInstance(): object
    {
        if (!self::$instance) {
            self::$instance = new ConnectDb();
        }
        return self::$instance;
    }

    public function getConnection(): object
    {
        return $this->conn;
    }


    public function insert_records($table, $parameters)
    {

        $columns = implode("`,`", array_keys($parameters));
        $values = implode("','", $parameters);
        try {
            $stmt = $this->conn->prepare("INSERT INTO `" . $table . "` (`" . $columns . "`) VALUES ('" . $values . "')");
            $stmt->execute();
            return $this->conn->lastInsertId();
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }


    /**
     * @throws Exception
     */
    public function insertRecords($table, $data)
    {

        if (!empty($data) && is_array($data)) {
            $columns = '';
            $values = '';
            $i = 0;
            $columnString = implode(',', array_keys($data));
            $valueString = ":" . implode(',:', array_keys($data));
            $sql = "INSERT INTO $table ($columnString) VALUES ($valueString)";
            $query = $this->conn->prepare($sql);

            foreach ($data as $key => $val) {
                $query->bindValue(':' . $key, $val);
            }
            $insert = $query->execute();
            if ($insert) {
                return $this->conn->lastInsertId();
            } else {
                return false;
            }
        } else {
            //throw new Exception('data variable not found');
            return false;
        }
    }


    public function update_row($table_name, $form_data, $where_clause = '')
    {
        try {
            $whereSQL = '';
            if (!empty($where_clause)) {
                if (substr(strtoupper(trim($where_clause)), 0, 5) != 'WHERE') {
                    $whereSQL = " WHERE " . $where_clause;
                } else {
                    $whereSQL = " " . trim($where_clause);
                }
            }
            $sql = "UPDATE `" . $table_name . "` SET ";

            $sets = array();
            foreach ($form_data as $column => $value) {
                $sets[] = "" . $column . " = '" . $value . "'";
            }

            $sql .= implode(', ', $sets);
            $sql .= $whereSQL;
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }

    }


    /**
     * @throws Exception
     */
    function update_record($table, $data, $conditions)
    {
        try {

            if (!empty($data) && is_array($data)) {
                $colvalSet = '';
                $whereSql = '';
                $i = 0;

                foreach ($data as $key => $val) {
                    $pre = ($i > 0) ? ', ' : '';
                    $val = htmlspecialchars(strip_tags($val));
                    $colvalSet .= $pre . $key . "='" . $val . "'";
                    $i++;
                }
                if (!empty($conditions) && is_array($conditions)) {
                    $whereSql .= ' WHERE ';
                    $i = 0;
                    foreach ($conditions as $key => $value) {
                        $pre = ($i > 0) ? ' AND ' : '';
                        $whereSql .= $pre . $key . " = '" . $value . "'";
                        $i++;
                    }
                }
                $sql = "UPDATE " . $table . " SET " . $colvalSet . $whereSql;
                $query = $this->conn->prepare($sql);
                $update = $query->execute();
                $api_error['status'] = 'true';
                $api_error['affected_rows'] = $query->rowCount();
            } else {
                $api_error['status'] = 'false';
                $api_error['affected_rows'] = 0;
                $api_error['message'] = "Record not found";
                //throw new Exception($api_error);
            }
        } catch (PDOException $e) {
            $api_error['status'] = 'false';
            $api_error['message'] = $e->getMessage();
            $api_error['code'] = $e->getCode();
            //throw new Exception($e);

        }
        return $api_error;
    }
    function update_record_new($table, $data, $conditions)
    {
        try {
    
            if (!empty($data) && is_array($data)) {
    
                $setPart = [];
                $wherePart = [];
                $params = [];
    
                // SET part
                foreach ($data as $key => $val) {
                    $setPart[] = "$key = :set_$key";
                    $params[":set_$key"] = $val;
                }
    
                // WHERE part
                foreach ($conditions as $key => $val) {
                    $wherePart[] = "$key = :where_$key";
                    $params[":where_$key"] = $val;
                }
    
                $sql = "UPDATE $table 
                        SET " . implode(', ', $setPart) . "
                        WHERE " . implode(' AND ', $wherePart);
    
                $query = $this->conn->prepare($sql);
                $query->execute($params);
    
                return [
                    'status' => 'true',
                    'affected_rows' => $query->rowCount()
                ];
    
            } else {
                return [
                    'status' => 'false',
                    'affected_rows' => 0,
                    'message' => 'Record not found'
                ];
            }
    
        } catch (PDOException $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function updateRow($table, $data, $conditions)
    {
        try {
            if (!empty($data) && is_array($data)) {
                $colvalSet = '';
                $whereSql = '';
                $i = 0;

                foreach ($data as $key => $val) {
                    $pre = ($i > 0) ? ', ' : '';
                    $val = $val;
                    $colvalSet .= $pre . $key . "='" . $val . "'";
                    $i++;
                }
                if (!empty($conditions) && is_array($conditions)) {
                    $whereSql .= ' WHERE ';
                    $i = 0;
                    foreach ($conditions as $key => $value) {
                        $pre = ($i > 0) ? ' AND ' : '';
                        $whereSql .= $pre . $key . " = '" . $value . "'";
                        $i++;
                    }
                }
                $sql = "UPDATE " . $table . " SET " . $colvalSet . $whereSql;
                $query = $this->conn->prepare($sql);
                $update = $query->execute();
                $api_error['status'] = 'true';
                $api_error['affected_rows'] = $query->rowCount();
            } else {
                $api_error['status'] = 'false';
                $api_error['affected_rows'] = 0;
                $api_error['message'] = "Record not found";
                throw new Exception($api_error);
            }
        } catch (PDOException $e) {
            throw new Exception($e);

        }
        return $api_error;
    }

    public function deleteRow($tbname, $column_name, $id)
    {
        try {
            $delete_stmt = $this->conn->prepare("DELETE FROM $tbname WHERE $column_name = '" . $id . "'");
            $delete_stmt->bindparam(":$column_name", $id);
            $delete_stmt->execute();
            return true;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }


    public function voucher_code($site_id)
    {
        $sql = "SELECT id, coupon_code, site_id FROM `op2mro9899_coupons` WHERE site_id = '" . $site_id . "' ORDER BY id DESC LIMIT 0, 1";
        try {
            $stmt_prepare = $this->conn->query($sql);
            $stmt_prepare->execute();
            $voucher = $stmt_prepare->fetchAll(PDO::FETCH_ASSOC);
            return $voucher[0]['coupon_code'];
            $db = null;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function isEmailExists($email, $site_id)
    {
        $sql_query = "SELECT user_email, pwd_status FROM op2mro9899_customers_login WHERE user_email = :email AND site_id = :site_id";
        try {
            $stmt_prepare = $this->conn->prepare($sql_query);
            $stmt_prepare->bindParam("email", $email);
            $stmt_prepare->bindParam("site_id", $site_id);
            $stmt_prepare->execute();
            $row_count = $stmt_prepare->rowCount();
            return $row_count;
        } catch (PDOException $e) {
            throw new Exception('Something went wrong');
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function login_customer($user_email, $user_password, $site_id)
    {
        $sql = "SELECT id, user_email, user_password, user_first_name, user_last_name, customer_id, unique_key, site_id, pwd_status FROM op2mro9899_customers_login WHERE 
				user_email = :user_email AND user_password = :user_password AND site_id = :site_id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("user_email", $user_email);
            $stmt->bindParam("user_password", $user_password);
            $stmt->bindParam("site_id", $site_id);
            $stmt->execute();
            $userRow = $stmt->fetch(PDO::FETCH_OBJ);
            return $userRow;
        } catch (PDOException $e) {
            throw new Exception('Login error');
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function holiday_list()
    {
        $current_date = date("Y-m-d");
        try {
            $stmt = $this->conn->prepare("SELECT holiday_date FROM op2mro9899_holiday WHERE holiday_date >= CURDATE() AND allowed_date = 0");
            $stmt->execute();
            $all_records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $all_records;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }


    public function match_holiday_date($holiday_date)
    {
        $sql = "SELECT holiday_date, holidat_desc FROM op2mro9899_holiday WHERE holiday_date = :holiday_date";
        try {
            $holiday_stmts = $this->conn->prepare($sql);
            $holiday_stmts->bindParam('holiday_date', $holiday_date);
            $holiday_stmts->execute();
            $holiday_records = $holiday_stmts->fetchAll(PDO::FETCH_OBJ);
            return $holiday_records;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }


    public function checkOrderID($order_id)
    {
        $sql_query = "SELECT * FROM op2mro9899_tmp_order WHERE order_id = :order_id";
        try {
            $stmt_prepare = $this->conn->prepare($sql_query);
            $stmt_prepare->bindParam("order_id", $order_id);
            $stmt_prepare->execute();
            $order_ids = $stmt_prepare->fetch(PDO::FETCH_OBJ);
            return $order_ids;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function chk_usr_salt($usr_key)
    {
        $sql = "SELECT id, customer_id, unique_key FROM op2mro9899_customers_login WHERE unique_key = :usr_key";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("usr_key", $usr_key);
            $stmt->execute();
            $record = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $record;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function product_detail_byid($pid)
    {
        $sql = "SELECT * FROM op2mro9899_products WHERE pid = :pid";
        try {
            $statemtnt = $this->conn->prepare($sql);
            $statemtnt->bindParam("pid", $pid);
            $statemtnt->execute();
            $product_records = $statemtnt->fetch(PDO::FETCH_OBJ);
            return $product_records;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    function product_detail_by_siteid($product_id, $site_id)
    {
        $sql = "SELECT product_id, price, site_id FROM op2mro9899_products_price WHERE product_id = :product_id AND site_id = :site_id";
        try {
            $stmts = $this->conn->prepare($sql);
            $stmts->bindParam('site_id', $site_id);
            $stmts->bindParam('product_id', $product_id);
            $stmts->execute();
            $productPrices = $stmts->fetch(PDO::FETCH_OBJ);
            return $productPrices;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function gift_item_byid($gift_id)
    {
        $sql = "SELECT * FROM op2mro9899_gifts_type WHERE id = :gift_id";
        try {
            $gift_statement = $this->conn->prepare($sql);
            $gift_statement->bindParam("gift_id", $gift_id);
            $gift_statement->execute();
            return $gift_statement->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }

    }

    public function user_payment_details($oid)
    {
        $sql = "SELECT * FROM op2mro9899_payments WHERE order_id = :oid";
        try {
            $oid_stmt = $this->conn->prepare($sql);
            $oid_stmt->bindparam("oid", $oid);
            $oid_stmt->execute();
            $p_detail = $oid_stmt->fetchAll(PDO::FETCH_OBJ);
            return $p_detail;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function invoice_order_details($order_id)
    {
        $sql = "SELECT * FROM op2mro9899_ordered_product WHERE order_id = :order_id";
        try {
            $invoice_stmt = $this->conn->prepare($sql);
            $invoice_stmt->bindparam("order_id", $order_id);
            $invoice_stmt->execute();
            $invoice_order = $invoice_stmt->fetchAll(PDO::FETCH_OBJ);
            return $invoice_order;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function user_billing_addresss($user_id, $site_id)
    {
        $sql_stmt = "SELECT * FROM op2mro9899_customers_billing_address WHERE user_id = :user_id AND site_id = :site_id AND default_address = 1";
        try {
            $billing_stmt = $this->conn->prepare($sql_stmt);
            $billing_stmt->bindParam("user_id", $user_id);
            $billing_stmt->bindParam("site_id", $site_id);
            $billing_stmt->execute();
            $billing_address = $billing_stmt->fetchAll(PDO::FETCH_OBJ);
            return $billing_address;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function user_billing_addresss_custID($cust_id, $site_id)
    {
        $sql_stmt = "SELECT * FROM op2mro9899_customers_billing_address WHERE customer_id = :cust_id AND site_id = :site_id AND default_address = 1";
        try {
            $billing_stmt = $this->conn->prepare($sql_stmt);
            $billing_stmt->bindParam("cust_id", $cust_id);
            $billing_stmt->bindParam("site_id", $site_id);
            $billing_stmt->execute();
            $billing_address_cust = $billing_stmt->fetchAll(PDO::FETCH_OBJ);
            return $billing_address_cust;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function holiday_charges($delivery_date)
    {
        $sql = "SELECT id, holiday_date, special_charges, allowed_date FROM op2mro9899_holiday WHERE holiday_date = :delivery_date AND allowed_date = 1";
        try {
            $del_charges = $this->conn->prepare($sql);
            $del_charges->bindparam("delivery_date", $delivery_date);
            $del_charges->execute();
            $holoday_charge = $del_charges->fetch(PDO::FETCH_OBJ);
            return $holoday_charge;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function get_category_name_by_id($cat_id)
    {
        $sql = "SELECT cat_id, category_name FROM op2mro9899_category WHERE cat_id = :cat_id";
        try {
            $cat_stmt = $this->conn->prepare($sql);
            $cat_stmt->bindparam('cat_id', $cat_id);
            $cat_stmt->execute();
            $cat_name = $cat_stmt->fetchAll(PDO::FETCH_OBJ);
            return json_encode($cat_name);
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function prepare_postcode($str)
    {
        $str = strtoupper($str);
        $str = trim($str);
        if (substr($str, -4, 1) != ' ') {
            $str = substr($str, 0, strlen($str) - 3) . " " . substr($str, -3);
        }
        return $str;
    }

    private function default_delivery_charge($site_id)
    {
        $sql = "SELECT location_name, outer_post_code, inner_post_code, delivery_charges, site_id 
				FROM op2mro9899_shipping WHERE outer_post_code = 'XXX' AND inner_post_code = 'XXX' AND site_id = '" . $site_id . "'";
        try {
            $dbstmt = $this->conn->query($sql);
            $dbstmt->execute();
            $shipping_cost = $dbstmt->fetch(PDO::FETCH_OBJ);
            return $shipping_cost;
        } catch (PDOException $e) {
            echo '{"error":{"text":' . $e->getMessage() . '}}';
            return false;
        }
    }

    private function setOuterShippingCharge($outerPostCode, $innerPostCode, $site_id)
    {
        $sql = "SELECT id, location_name, outer_post_code, inner_post_code, delivery_charges, holiday_charges, 
                holiday_date, site_id FROM `op2mro9899_shipping` WHERE site_id = '" . $site_id . "' 
                AND (outer_post_code = '" . $outerPostCode . "' OR inner_post_code = '" . $innerPostCode . "') 
                ORDER BY id DESC";
        try {
            $dbStmt = $this->conn->query($sql);
            $dbStmt->execute();
            $record = $dbStmt->fetch(PDO::FETCH_OBJ);
            return $record;
        } catch (PDOException $exception) {
            echo '{"error":{"text":' . $exception->getMessage() . '}}';
            return false;
        }
    }

    public function get_shipping_charge($post_code, $site_id)
    {
        $chkPcodes = $this->prepare_postcode($post_code);
        $explode = explode(' ', $chkPcodes);
        $outerPostCode = $explode[0];
        $innerPostCode = $explode[1];

        $sql = "SELECT location_name, outer_post_code, inner_post_code, delivery_charges, holiday_charges, holiday_date, site_id  FROM `op2mro9899_shipping` 
                WHERE site_id = '" . $site_id . "' AND outer_post_code = '" . $outerPostCode . "' AND inner_post_code = '" . $innerPostCode . "'";
        try {
            $dbstmt = $this->conn->query($sql);
            $dbstmt->execute();
            $shipping_cost = $dbstmt->fetch(PDO::FETCH_OBJ);
            if (empty($shipping_cost)) {
                $potCode = $this->setOuterShippingCharge($outerPostCode, $innerPostCode, $site_id);
                if (empty($potCode)) {
                    $potCode = $this->default_delivery_charge($site_id);
                }
                return $potCode;
            }
            return $shipping_cost;
        } catch (PDOException $e) {
            echo '{"error":{"text":' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function check_ordered_process($userid, $siteid, $orderdate)
    {

        $sql = "SELECT * FROM op2mro9899_tmp_order WHERE user_id = :userid AND site_id = :siteid AND order_date = :orderdate AND order_process = 0 AND submit_process = 0 ORDER BY id DESC";
        try {
            $dbstmt = $this->conn->prepare($sql);
            $dbstmt->bindparam('userid', $userid);
            $dbstmt->bindparam('siteid', $siteid);
            $dbstmt->bindparam('orderdate', $orderdate);
            $dbstmt->execute();
            $rawQuery = $dbstmt->queryString ?: "";
            $record = $dbstmt->fetch(PDO::FETCH_OBJ) ?: [];
            if (empty($record)) {
                $args = ["shop_id" => $siteid, "user_id" => $userid, "last_query" => $rawQuery];
                $args["error_text"] = json_encode(["user_id" => $userid, "site_id" => $siteid, "order_date" => $orderdate]);
                $this->errorLogInfo($args);
            }
            return $record;
        } catch (Exception $e) {
            $args = [
                "error_message" => $e->getMessage(),
                "error_code" => $e->getCode(),
                "error_file" => $e->getFile(),
                "error_text" => $e
            ];
            $this->errorLogInfo($args);
            return ["error" => "true", "message" => $e->getMessage()];
        }

    }

    public function ordered_process($userid, $siteid, $orderdate)
    {
        $sqlStmt = "SELECT * FROM op2mro9899_tmp_order WHERE user_id = '" . $userid . "' AND site_id = '" . $siteid . "' 
                                AND order_date = '" . $orderdate . "' 
                                AND order_process = '0' AND submit_process = '0' ORDER BY id DESC";
        try {
            $dbstmt = $this->conn->query($sqlStmt);
            $dbstmt->execute();
            $rawQuery = $dbstmt->queryString ?: "";
            $record = $dbstmt->fetch(PDO::FETCH_OBJ) ?: [];
            if (empty($record)) {
                $args = ["shop_id" => $siteid, "user_id" => $userid, "last_query" => $rawQuery];
                $args["error_text"] = json_encode(["user_id" => $userid, "site_id" => $siteid, "order_date" => $orderdate]);
                $this->errorLogInfo($args);
            }
            return $record;
        } catch (Exception $e) {
            $args = [
                "error_message" => $e->getMessage(),
                "error_code" => $e->getCode(),
                "error_file" => $e->getFile(),
                "error_text" => $e
            ];
            $this->errorLogInfo($args);
            return ["error" => "true", "message" => $e->getMessage()];
        }
    }

    public function checkOrderIDSiteID($order_id, $siteID)
    {
        $sql_query = "SELECT * FROM op2mro9899_tmp_order WHERE order_id = :order_id AND site_id = :siteID";
        try {
            $stmt_prepare = $this->conn->prepare($sql_query);
            $stmt_prepare->bindParam("order_id", $order_id);
            $stmt_prepare->bindParam("siteID", $siteID);
            $stmt_prepare->execute();
            return $stmt_prepare->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }
    
    public function remindOrdersSiteID($siteID)
    {
        $sql_query = "SELECT * FROM op2mro9899_tmp_order WHERE event_val IS NOT NULL AND is_remind = :remind AND site_id = :siteID";
        try {
            $stmt_prepare = $this->conn->prepare($sql_query);
            $stmt_prepare->bindValue("remind", 1, PDO::PARAM_INT);
            $stmt_prepare->bindValue("siteID", $siteID, PDO::PARAM_INT);
            $stmt_prepare->execute();
            return $stmt_prepare->fetchAll(PDO::FETCH_OBJ); // fetchAll to get array of orders
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function giftStatusByCategoryId($productid)
    {
        $sqlStmt = "SELECT t.cat_id, t.category_name, t.parent_category, t.cat_order, t.gift_status, t1.pid, t1.cat_id, t1.status
                    FROM op2mro9899_category AS t INNER JOIN op2mro9899_products_relation AS t1 ON t.cat_id = t1.cat_id
                    WHERE t1.pid = :productid LIMIT 0 , 1";
        try {
            $stmt = $this->conn->prepare($sqlStmt);
            $stmt->bindParam("productid", $productid);
            $stmt->execute();
            $record = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $record;
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }


    public function checkUserAuth(string $user_key, int $site_id)
    {
        $sql = "select id, customer_id, unique_key, site_id FROM op2mro9899_customers_login 
                WHERE unique_key = :user_key AND site_id = :site_id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("user_key", $user_key);
            $stmt->bindParam("site_id", $site_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    /**
     * @return user records
     */
    public function getUserRecord(string $user_key, int $site_id)
    {
        $authCheck = $this->checkUserAuth($user_key, $site_id);
        if (empty($authCheck)) {
            return ['status' => 'false', 'message' => 'Something went wrong!!!!'];
        }
        $user_id = '';
        if ($user_key == $authCheck->unique_key) {
            $user_id = $authCheck->id;
        }
        $sql = "SELECT * FROM op2mro9899_customers_billing_address WHERE user_id = :user_id AND default_address = 1";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam('user_id', $user_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }

    public function check_valid_coupon($coupon_code, $site_id)
    {
        $valid_from_date = date("Y-m-d");
        $valid_upto_date = date("Y-m-d");
        $sql = "SELECT * FROM `op2mro9899_coupons` WHERE `valid_from` <= :valid_from_date  
                AND `valid_upto`  >= :valid_upto_date 
				AND `total_coupons` > 0 
                AND coupon_code = :coupon_code 
                AND site_id = :site_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindparam("valid_from_date", $valid_from_date);
        $stmt->bindparam("valid_upto_date", $valid_upto_date);
        $stmt->bindparam("coupon_code", $coupon_code);
        $stmt->bindparam("site_id", $site_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function update_coupon_number($couponCode, $site_id)
    {
        $coupon = $this->check_valid_coupon($couponCode, $site_id);
        if (empty($checkCoupon)) {
            return json_encode(array('status' => 'false', 'msg' => 'Not a valid coupon!'));
        }
        $coupon_id = $coupon->id;
        $total_coupons = $coupon->total_coupons;
        $decrease_number = $total_coupons - 1;
        $coupon_args = ['total_coupons' => $decrease_number];
        $condition = ['id' => $coupon_id];
        $q = $this->update_row('op2mro9899_coupons', $coupon_args, $condition);
        if ($q) {
            return json_encode(array('msg' => 'updated successfully', 'status' => 'true'));
        } else {
            return json_encode(array('msg' => 'something went wrong please try again later', 'status' => 'false'));
        }
    }

    public function getProductDetailByPid($product_id)
    {
        $sql = "SELECT p.pid, p.product_name, p.regular_price, p.large_price, p.disscount_price, p.product_code, pi.img_id, pi.medium_path, pi.thumbnail_path, pi.pid, 
				c.pid, GROUP_CONCAT(DISTINCT(c.cat_id) SEPARATOR ',') as `cat_id`, c.status 
                FROM `op2mro9899_products` p 
                INNER JOIN `op2mro9899_products_image` pi ON p.pid = pi.pid 
                INNER JOIN `op2mro9899_products_relation` c ON p.pid = c.pid 
                WHERE p.pid = :product_id GROUP BY pi.pid";
                
        $sql = "SELECT p.pid, p.product_name, p.regular_price, p.large_price, p.disscount_price, p.product_code, pi.img_id, pi.medium_path, pi.thumbnail_path, pi.pid, 
				c.pid, GROUP_CONCAT(DISTINCT(c.cat_id) SEPARATOR ',') as `cat_id`, c.status 
                FROM `op2mro9899_products` p 
                LEFT JOIN `op2mro9899_products_image` pi ON p.pid = pi.pid 
                INNER JOIN `op2mro9899_products_relation` c ON p.pid = c.pid 
                WHERE p.pid = :product_id GROUP BY pi.pid";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("product_id", $product_id);
            $stmt->execute();
            return $stmt->fetchObject();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function get_product_bypid_andsiteid(int $product_id, int $site_id): object
    {
        $sql = "SELECT product_id, price, site_id FROM op2mro9899_products_price 
                WHERE product_id = :product_id AND site_id = :site_id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("product_id", $product_id);
            $stmt->bindParam("site_id", $site_id);
            $stmt->execute();
            return $stmt->fetchObject();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function category_on_menu($site_id)
    {
        $sql = "SELECT a.cat_id, a.category_name, a.menu, a.cat_order, a.cat_type, a.parent_category, a.cat_order, b.id, b.category_id, b.site_id 
				FROM op2mro9899_category a INNER JOIN op2mro9899_category_relation b
				ON a.cat_id = b.category_id 
                WHERE a.parent_category = 0 AND a.menu = 1 AND b.site_id = :site_id 
                ORDER BY a.cat_order ASC";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("site_id", $site_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function allChildCategory(int $site_id, int $parentID): array
    {

        $sql = "SELECT t1.cat_id, t1.category_name, t1.category_description, t1.parent_category, t1.cat_order,
				t2.full_path, t2.medium_path, t2.thumbnail_path, t2.site_id, t2.cat_id, t3.category_id 
				FROM op2mro9899_category t1 
				INNER JOIN op2mro9899_category_image t2 ON t1.cat_id = t2.cat_id 
				INNER JOIN op2mro9899_category_relation t3 ON t1.cat_id = t3.category_id 
				WHERE t2.site_id = :site_id AND t1.parent_category = :parentID GROUP BY t2.cat_id ORDER BY t1.cat_order ASC";
		$sql = "SELECT t1.cat_id, t1.category_name, t1.category_description, t1.parent_category, t1.cat_order,
				t2.full_path, t2.medium_path, t2.thumbnail_path, t2.cat_id as categoryid, t3.category_id , t3.site_id 
				FROM op2mro9899_category t1 
				LEFT JOIN op2mro9899_category_image t2 ON t1.cat_id = t2.cat_id 
				INNER JOIN op2mro9899_category_relation t3 ON t1.cat_id = t3.category_id 
				WHERE t3.site_id = :site_id AND t1.parent_category = :parentID AND t1.menu = 1 GROUP BY t3.category_id ORDER BY t1.cat_order ASC;";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("site_id", $site_id);
            $stmt->bindParam("parentID", $parentID);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function get_page_content_by_id($page_id)
    {
        $sql = "SELECT * FROM op2mro9899_pages WHERE id = :page_id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam('page_id', $page_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function getGalleryCategory($site_id)
    {
        $sql = "SELECT g.id, g.category_name, g.medium_path, g.status, g.cat_order, gr.gallery_cat_id, gr.site_id 
				FROM op2mro9899_gallery_category g 
				INNER JOIN op2mro9899_gallery_category_relation gr ON g.id=gr.gallery_cat_id 
				WHERE g.status = 1 AND gr.site_id = :site_id ORDER BY g.cat_order ASC";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindparam("site_id", $site_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function getall_testimonial()
    {
        $sql = "SELECT user_title, user_content FROM `op2mro9899_testimonial` WHERE TRUE AND status = 1";
        try {
            $stmts = $this->conn->query($sql);
            $stmts->execute();
            return $stmts->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function get_category_detail(int $site_id, int $cat_ids)
    {
        $sql = "SELECT t.cat_id, t.category_name, t.category_description, t1.full_path, t1.medium_path, t1.thumbnail_path, t1.site_id, t1.cat_id
				FROM op2mro9899_category t 
				INNER JOIN op2mro9899_category_image t1 ON t.cat_id = t1.cat_id 
                WHERE t.cat_id = :cat_ids AND t1.site_id = :site_id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("site_id", $site_id);
            $stmt->bindParam("cat_ids", $cat_ids);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function get_product_bysiteid_andcategoryid(int $site_id, int $cat_id): array
    {
        $sql = "SELECT p.pid, p.product_name, p.short_description, p.description, p.regular_price, p.disscount_price, pr.pid, pr.cat_id, pr.status, pr.product_order, pq.pid, pq.site_id, t.product_id, t.price, t.site_id 
				FROM `op2mro9899_products` AS p 
				INNER JOIN op2mro9899_products_relation pr ON p.pid = pr.pid 
				INNER JOIN op2mro9899_product_site_relation pq ON p.pid = pq.pid 
				INNER JOIN op2mro9899_products_price t ON p.pid = t.product_id 
				WHERE pr.cat_id = :cat_id AND  pq.site_id = :site_id AND t.site_id = :site_id GROUP by p.pid ORDER BY pr.product_order ASC";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("site_id", $site_id);
            $stmt->bindParam("cat_id", $cat_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function get_all_parent_category()
    {
        $sql = "SELECT cat_id, category_name, parent_category FROM op2mro9899_category WHERE parent_category = '0'";
        try {
            $stmt = $this->conn->query($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function productDetailByID(int $product_id, int $site_id)
    {
        $sql = "SELECT t.pid, t.product_name, t.regular_price, t.description, t.short_description, t.large_price, t.disscount_price, t.product_code, t1.product_id, t1.price, t1.site_id FROM op2mro9899_products t
			   INNER JOIN op2mro9899_products_price t1 ON t.pid = t1.product_id WHERE t.pid = :product_id AND t1.site_id = :site_id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("product_id", $product_id);
            $stmt->bindParam("site_id", $site_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);;
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function get_product_image(int $product_id): array
    {
        $sql = "SELECT * FROM op2mro9899_products_image WHERE pid = :product_id ORDER BY image_order ASC";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("product_id", $product_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function getGiftsBySiteID(int $site_id): array
    {

        $sql = "SELECT g.id, g.gift_name, g.regular_price, g.disccount_price, g.description, g.short_note, g.full_path, g.medium_path, g.thumbnail_path, g.gift_order,
				gr.id, gr.gift_id, gr.site_id FROM op2mro9899_gifts g 
				INNER JOIN op2mro9899_gifts_relation gr
				ON g.id = gr.gift_id WHERE gr.site_id = :site_id ORDER BY g.gift_order LIMIT 5";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("site_id", $site_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function get_gifts_attributes(int $gift_id): array
    {
        $sql = "SELECT id, gift_cat_id, gifts_name, gifts_price FROM op2mro9899_gifts_type WHERE gift_cat_id = :gift_id";

        try {
            $stmts = $this->conn->prepare($sql);
            $stmts->bindParam('gift_id', $gift_id);
            $stmts->execute();
            return $stmts->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function get_attributes_price(int $pid): array
    {
        $sql = "SELECT id, gift_cat_id, gifts_name, gifts_price FROM op2mro9899_gifts_type WHERE id = :pid";
        try {
            $stmts = $this->conn->prepare($sql);
            $stmts->bindParam('pid', $pid);
            $stmts->execute();
            return $stmts->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function gifDetailByID(int $giftID): object
    {
        $sql = "SELECT * FROM op2mro9899_gifts WHERE id = :giftID";
        try {
            $stmts = $this->conn->prepare($sql);
            $stmts->bindparam("giftID", $giftID);
            $stmts->execute();
            return $stmts->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function getProductBySiteIdAndCategoryID(int $site_id, int $cat_id): array
    {
        $sql = "SELECT p.pid, p.product_name, p.description, p.short_description, p.regular_price, p.disscount_price, pr.pid, pr.cat_id, pr.product_order, pi.pid, pi.medium_path 
				FROM `op2mro9899_products` AS p
				INNER JOIN `op2mro9899_products_image` AS pi ON p.pid = pi.pid
				INNER JOIN op2mro9899_products_relation pr ON p.pid = pr.pid
				INNER JOIN op2mro9899_product_site_relation pq ON p.pid = pq.pid
				INNER JOIN op2mro9899_category_relation cr ON pr.cat_id = cr.category_id
				WHERE pq.site_id =:site_id AND cat_id =:cat_id GROUP BY product_name ORDER BY pr.product_order ASC";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("site_id", $site_id);
            $stmt->bindParam("cat_id", $cat_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function childCategoryByID(int $parents_id): array
    {
        $sql_query = "SELECT * FROM `op2mro9899_category` WHERE TRUE AND parent_category = :parents_id AND menu = 1 ORDER BY cat_id ASC";
        try {
            $stmt = $this->conn->prepare($sql_query);
            $stmt->bindParam("parents_id", $parents_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function searchProductByIds($post_vars)
    {

        $obj = new CustomFunctions();
        $search_string = isset($post_vars->user_keyword) ? str_replace(' ', '', $post_vars->user_keyword) : '';
        $site_id = $post_vars->site_id;
        if (isset($post_vars->price_range)) {
            if (empty($post_vars->parent_category)) {
                $cat_query = '';
            } else {
                $sub_cat = $obj->DecryptClientId($post_vars->parent_category);
                $cat_query = (($sub_cat <> '') ? $sub_cat : '');
            }
        }

        if (isset($post_vars->price_range)) {
            if (empty($post_vars->price_range)) {
                $query_str = ' ';
            } else {
                $price = $post_vars->price_range;
                $arr = explode('-', $price);
                $count = sizeof($arr);
                if ($count == 2) {
                    $query_str = 'AND t3.price BETWEEN ' . $arr[0] . ' AND ' . $arr[1] . '';
                } else {
                    $query_str = 'AND t3.price > ' . $arr[0] . '';
                }
            }
        }

        $sql = "SELECT t.pid, t.product_name, t.regular_price, t.large_price, t.disscount_price, t1.id, t1.pid, t1.cat_id, t2.medium_path, t2.pid, t3.product_id, t3.price, t3.site_id
				FROM `op2mro9899_products` t 
				INNER JOIN `op2mro9899_products_relation` t1 ON t.pid = t1.pid
				INNER JOIN `op2mro9899_products_image` t2 ON t.pid = t2.pid
				INNER JOIN `op2mro9899_products_price` t3 ON t.pid = t3.product_id 
				WHERE REPLACE(t.product_name, ' ', '') LIKE '%$search_string%' 
				AND REPLACE(t1.cat_id, ' ', '') LIKE '%$cat_query%' AND t3.site_id = $site_id $query_str GROUP BY t1.pid";
        try {
            $searhStmt = $this->conn->query($sql);
            $sproducts = $searhStmt->fetchAll(PDO::FETCH_OBJ);
            $result = array();
            foreach ($sproducts as $key => $val) { //print_r($val);
                $data = array('pid' => $obj->EncryptClientId($val->pid), 'product_name' => $val->product_name,
                    'regular_price' => $val->regular_price, 'price' => $val->price, 'large_price' => $val->large_price, 'disscount_price' => $val->disscount_price,
                    'img' => $val->medium_path,);
                array_push($result, $data);
            }
            echo json_encode($result);
        } catch (PDOException $e) {
            echo '{"error":{"text":' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function getAllChildCategory(): array
    {
        $sql = "SELECT * FROM `op2mro9899_category` WHERE parent_category <> 0";
        try {
            $child_stmt = $this->conn->query($sql);
            return $child_stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function gallery_subcat(int $cid): array
    {
        $sql = "SELECT id, gallery_name, category_id, category_order, cat_status FROM op2mro9899_galleries WHERE category_id = :cid AND cat_status = 1 ORDER BY category_order ASC";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("cid", $cid);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function gallery_subcat_image(int $gal_id): array
    {
        $sql = "SELECT * FROM `op2mro9899_gallery_images` WHERE gid = :gal_id ORDER BY image_order ASC LIMIT 0, 1";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("gal_id", $gal_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function child_category_menu(int $parents_id): array
    {
        $sql_query = "SELECT cat_id, category_name, menu, parent_category, cat_order, cat_type FROM `op2mro9899_category` WHERE TRUE AND parent_category = :parents_id AND 
					  menu = 1 ORDER BY cat_order ASC";
        try {
            $stmt = $this->conn->prepare($sql_query);
            $stmt->bindParam("parents_id", $parents_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }
    
    public function child_category_menu_sitewise(int $site_id,int $parents_id): array
    {
        $sql_query = "SELECT cat_id, category_name, menu, parent_category, cat_order, cat_type FROM `op2mro9899_category` WHERE TRUE AND parent_category = :parents_id AND 
					  menu = 1 ORDER BY cat_order ASC";
	    $sql_query = "SELECT cat_id, category_name, menu, parent_category, cat_order, cat_type FROM op2mro9899_category t1 
	                    INNER JOIN op2mro9899_category_relation t3 ON t1.cat_id = t3.category_id 
	                    WHERE TRUE AND t3.site_id = :site_id AND t1.parent_category = :parents_id AND menu = 1 ORDER BY cat_order ASC";
        try {
            $stmt = $this->conn->prepare($sql_query);
            $stmt->bindParam("site_id", $site_id);
            $stmt->bindParam("parents_id", $parents_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function rollbackOrder($order_id)
    {
        $update_args = ['order_process' => '0', 'submit_process' => '0'];
        $condition = ['order_id' => $order_id];
        $this->deleteRow('op2mro9899_payments', 'order_id', $order_id);
        $this->deleteRow('op2mro9899_ordered_product', 'order_id', $order_id);
        $this->deleteRow('op2mro9899_delivery_address', 'order_id', $order_id);
        return $this->update_record('op2mro9899_tmp_order', $update_args, $condition);
    }

    public function fetchHeaderTitle($site_id)
    {
        $sql = "SELECT  * FROM op2mro9899_header_title WHERE  `site_id` = :site_id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam("site_id", $site_id);
            $stmt->execute();
            $rec = $stmt->fetch(PDO::FETCH_OBJ);
            return $rec->user_content ?? '';
        } catch (PDOException $exception) {
            echo $exception->getMessage();
            return false;
        }
    }

    public function errorLogInfo($args)
    {
        $array_args = [
            "error_message" => $args["error_message"] ?? "NULL",
            "error_code" => $args["error_code"] ?? "NULL",
            "error_file" => $args["error_file"] ?? "NULL",
            "error_text" => $args["error_text"] ?? "NULL",
            "shop_id" => SITE_ID,
            "user_id" => $args["user_id"] ?? 0,
            "order_id" => $args["order_id"] ?? 0,
            "delivery_address" => $args["delivery_address"] ?? "NULL",
            "product_infio" => $args["product_infio"] ?? "NULL",
            "last_query" => $args["last_query"] ?? "NULL",
            "device_type" => $args["device_type"] ?? "NULL"
        ];
        try {
            $this->insertRecords("op2mro9899_error_log", $array_args);
        } catch (Exception $e) {
            return false;
        }
    }
    
    // new
    
    public function get_allOccasion()
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM op2mro9899_occasion WHERE TRUE");
            $stmt->execute();
            $v_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $v_list;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
    
    public function get_allVariations()
    {
        try {
            $stmt = $this->conn->prepare("SELECT vid, variation, status FROM op2mro9899_variations WHERE TRUE");
            $stmt->execute();
            $v_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $v_list;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
    
    public function get_pv_all($id)
    {
        try {
            $stmt = $this->conn->prepare("
                SELECT pv.*, v.variation 
                FROM op2mro9899_product_variations pv 
                JOIN op2mro9899_variations v ON v.vid = pv.vid 
                WHERE pv.pid = :pid
            ");
            $stmt->execute([':pid' => $id]);
            $v_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $v_list;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
    
    public function get_row_by_id($tbname, $column_name, $id, $orderby = null)
    {
        if (null === $orderby) {
            $qstr = '';
        } else {
            $qstr = "ORDER BY $orderby ASC";
        }
        try {
            $stmt = $this->conn->prepare("SELECT * FROM $tbname WHERE $column_name = '" . $id . "' $qstr");
            $stmt->execute(array(":$column_name" => $id));
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $rows;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}
