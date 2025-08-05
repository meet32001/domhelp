<?php
if(isset($_POST['Submit'])) {
    echo "<pre>";
    $checked = implode(',', $_POST['checkbox']);
    echo $checked."<br>";
    
    $checked1= explode(',', $checked);
    echo print_r($checked1);
}

?>
<form action="configure.php" method="post">
<input type="checkbox" name="checkbox[]" value="hostess_name">hostess_name
<input type="checkbox" name="checkbox[]" value="hostess_familyname_en">hostess_familyname_en
<input type="checkbox" name="checkbox[]" value="hostess_id">hostess_id
<input type="checkbox" name="checkbox[]" value="hostess_firstname_en">hostess_firstname_en
<br>
<br>
<input type="submit" name="Submit" value="Submit">
</form>