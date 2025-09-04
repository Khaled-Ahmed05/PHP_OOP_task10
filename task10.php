<?php
class Book {
    public $name;
    public $links;

    public function __construct($name, $links) {
        $this->name = $name;
        $this->links = $links;
    }
}

class NamesAndLinks extends Book {
    public function printLink() {
        echo "<a href='{$this->links}'>{$this->name}</a>";        
    }
}

$book = new NamesAndLinks("book of twitter", "https://www.twitter.com");
$book->printLink();

?>



<!-- book
 
NamesAndLinks
  
<a href="{{ url of book }}">{{name of book}}</a>  -->