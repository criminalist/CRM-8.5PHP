<?php
$error = false;
if (!is_writable(FCPATH .'uploads/ticket_attachments')){
    $error = true;
    $requirement1 = "<span class='label label-danger'>No (Make uploads/ticket_attachments writable) - Permissions 755</span>";
} else {
    $requirement1 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/tasks')){
    $error = true;
    $requirement2 = "<span class='label label-danger'>No (Make uploads/tasks writable) - Permissions 755</span>";
} else {
    $requirement2 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/staff_profile_images')){
    $error = true;
    $requirement3 = "<span class='label label-danger'>No (Make uploads/staff_profile_images writable) - Permissions 755</span>";
} else {
    $requirement3 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/projects')){
    $error = true;
    $requirement4 = "<span class='label label-danger'>No (Make uploads/projects writable) - Permissions 755</span>";
} else {
    $requirement4 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/newsfeed')){
    $error = true;
    $requirement5 = "<span class='label label-danger'>No (Make uploads/newsfeed writable) - Permissions 755</span>";
} else {
    $requirement5 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/leads')){
    $error = true;
    $requirement6 = "<span class='label label-danger'>No (Make uploads/leads writable) - Permissions 755</span>";
} else {
    $requirement6 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/invoices')){
    $error = true;
    $requirement7 = "<span class='label label-danger'>No (Make uploads/invoices writable) - Permissions 755</span>";
} else {
    $requirement7 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/expenses')){
    $error = true;
    $requirement8 = "<span class='label label-danger'>No (Make uploads/expenses writable) - Permissions 755</span>";
} else {
    $requirement8 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/discussions')){
    $error = true;
    $requirement9 = "<span class='label label-danger'>No (Make uploads/discussions writable) - Permissions 755</span>";
} else {
    $requirement9 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/contracts')){
    $error = true;
    $requirement10 = "<span class='label label-danger'>No (Make uploads/contracts writable) - Permissions 755</span>";
} else {
    $requirement10 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/company')){
    $error = true;
    $requirement11 = "<span class='label label-danger'>No (Make uploads/company writable) - Permissions 755</span>";
} else {
    $requirement11 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/clients')){
    $error = true;
    $requirement12 = "<span class='label label-danger'>No (Make uploads/clients writable) - Permissions 755</span>";
} else {
    $requirement12 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH .'uploads/client_profile_images')){
    $error = true;
    $requirement13 = "<span class='label label-danger'>No (Make uploads/client_profile_images writable) - Permissions 755</span>";
} else {
    $requirement13 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable($config_path)){
    $error = true;
    $requirement14 = "<span class='label label-danger'>No (Make application/config.php writable) - Permissions 755 or 777</span>";
} else {
    $requirement14 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(APPPATH . 'config/database.php')){
    $error = true;
    $requirement15 = "<span class='label label-danger'>No (Make application/database.php writable) - Permissions - 755 or 777</span>";
} else {
    $requirement15 = "<span class='label label-success'>Ok</span>";
}
if (!is_writable(FCPATH . 'temp')){
    $error = true;
    $requirement16 = "<span class='label label-danger'>No (Make temp folder writable) - Permissions 755 or 777</span>";
} else {
    $requirement16 = "<span class='label label-success'>Ok</span>";
}

?>
<h3>Files/Folders Permissiions</h3>
<table class="table table-hover">
    <thead>
        <tr>
            <th><b>File/Folder</b></th>
            <th><b>Result</b></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>uploads/ticket_attachments</td>
            <td><?php echo $requirement1; ?></td>
        </tr>
        <tr>
            <td>uploads/tasks</td>
            <td><?php echo $requirement2; ?></td>
        </tr>
        <tr>
            <td>uploads/staff_profile_images</td>
            <td><?php echo $requirement3; ?></td>
        </tr>
        <tr>
            <td>uploads/projects</td>
            <td><?php echo $requirement4; ?></td>
        </tr>
        <tr>
            <td>uploads/newsfeed</td>
            <td><?php echo $requirement5; ?></td>
        </tr>
        <tr>
            <td>uploads/leads</td>
            <td><?php echo $requirement6; ?></td>
        </tr>
        <tr>
            <td>uploads/invoices</td>
            <td><?php echo $requirement7; ?></td>
        </tr>
        <tr>
            <td>uploads/expenses</td>
            <td><?php echo $requirement8; ?></td>
        </tr>
        <tr>
            <td>uploads/discussions</td>
            <td><?php echo $requirement9; ?></td>
        </tr>
        <tr>
            <td>uploads/contracts</td>
            <td><?php echo $requirement10; ?></td>
        </tr>
        <tr>
            <td>uploads/company</td>
            <td><?php echo $requirement11; ?></td>
        </tr>
        <tr>
            <td>uploads/clients</td>
            <td><?php echo $requirement12; ?></td>
        </tr>
        <tr>
            <td>uploads/client_profile_images</td>
            <td><?php echo $requirement13; ?></td>
        </tr>
        <tr>
            <td>config.php Writable</td>
            <td><?php echo $requirement14; ?></td>
        </tr>
        <tr>
            <td>database.php Writable</td>
            <td><?php echo $requirement15; ?></td>
        </tr>
        <tr>
            <td>/temp folder Writable</td>
            <td><?php echo $requirement16; ?></td>
        </tr>
    </tbody>
</table>
<hr />
<?php if ($error == true){
    echo '<div class="text-center alert alert-danger">You need to fix the requirements in order to install Perfex CRM</div>';
} else {
    echo '<div class="text-center">';
    echo form_open($this->uri->uri_string());
    echo form_hidden('permissions_success','true');
    echo '<button type="submit" class="btn btn-primary">Setup Database</button>';
    echo form_close();
    echo '</div>';
}
