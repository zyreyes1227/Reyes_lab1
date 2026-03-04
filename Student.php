<?php

class Student {
    private int    $id;
    private string $name;
    private string $email;
    private string $course;

        public function __construct(int $id, string $name, string $email, string $course) {
        $this->id     = $id;
        $this->name   = $name;
        $this->email  = $email;
        $this->course = $course;
    }

    
    public function getId():     int    { return $this->id; }
    public function getName():   string { return $this->name; }
    public function getEmail():  string { return $this->email; }
    public function getCourse(): string { return $this->course; }

    
    public function setName(string $v):   void { $this->name   = $v; }
    public function setEmail(string $v):  void { $this->email  = $v; }
    public function setCourse(string $v): void { $this->course = $v; }

    

   
    public function getNameUpper(): string {
        return strtoupper($this->name);
    }

    
    public function getNameLength(): int {
        return strlen($this->name);
    }

    
    public function getFormattedName(): string {
        return ucwords(trim($this->name));
    }

    
    public function getEmailDomain(): string {
        return strstr($this->email, '@');
    }

    
    public function getInitials(): string {
        $parts = explode(' ', trim($this->name));
        $initials = '';
        
        foreach ($parts as $part) {
            if (!empty($part)) {
                $initials .= strtoupper(substr($part, 0, 1));
            }
        }
        return $initials;
    }

   
    public function toArray(): array {
        return [
            'id'     => $this->id,
            'name'   => $this->name,
            'email'  => $this->email,
            'course' => $this->course,
        ];
    }
}
?>