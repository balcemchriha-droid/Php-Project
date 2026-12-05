<?php
class User {
    private int $id;
    private string $firstName;
    private string $lastName;
    private string $email;
    private string $phone;
    private string $password;   // password already hashed
    private string $address;
    private string $role;
    private array $orders = [];
    private DateTime $createdAt;

    public function __construct(int $id, string $firstName, string $lastName, string $email,
        string $password, string $phone, string $address, string $role = "customer", array $orders = []) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->password = $password;
        $this->phone = $phone;
        $this->address = $address;
        $this->role = $role;
        $this->createdAt = new DateTime();
        $this->orders = $orders;
    }
    public function getId() { return $this->id; }
    public function getFirstName() { return $this->firstName; }
    public function getLastName() { return $this->lastName; }
    public function getEmail() { return $this->email; }
    public function getPhone() { return $this->phone; }
    public function getAddress() { return $this->address; }
    public function getRole() { return $this->role; }
    public function setFirstName(string $firstName) { $this->firstName = $firstName; }
    public function setLastName(string $lastName) { $this->lastName = $lastName; }
    public function setEmail(string $email) { $this->email = $email; }
    public function setPhone(string $phone) { $this->phone = $phone; }
    public function setAddress(string $address) { $this->address = $address; }
    public function setPassword(string $password) { $this->password = password_hash($password, PASSWORD_DEFAULT); }
    public function verifyPassword(string $password) { return password_verify($password, $this->password); }
    public function isValidEmail() { return filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false; }
}