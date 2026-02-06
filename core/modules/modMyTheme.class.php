<?php
class modMyTheme {
    public function __construct($db) {
        $this->db = $db;
        $this->number = 500000; // Unique ID
        $this->name = "MyTheme";
        $this->description = "Modern Dark Sidebar Theme for Dolibarr";
        $this->version = '1.0';
        $this->family = "base"; // Appears in the 'Base' section of modules
        $this->enabled = 1;
        $this->flags = 0;
    }

    /**
     * Function called when module is enabled. 
     * In a theme module, we usually don't need to do anything here.
     */
    public function init($options = '') {
        return 1;
    }
}