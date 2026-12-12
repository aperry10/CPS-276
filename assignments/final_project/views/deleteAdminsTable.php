
<?php
/**
 * deleteAdminstable.php
 *
 * Update/Delete Admin page.
 * Displays admins and staff in an editable table.
 * updateDeleteAdmins.js loads records and handles
 * updating and deleting through Fetch.
 */

function init() {
    return <<<HTML

<div class="container mt-5">

  <h2>Update or Delete Admin</h2>

  <p id="listMessage"></p>

  <div id="adminsPanel">

    <table class="table table-striped table-bordered"
           id="adminsTable"
           data-mode="update">

      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Email</th>
          <th>Status</th>
          <th>Update</th>
          <th>Delete</th>
        </tr>
      </thead>

      <tbody id="adminsTableBody">
      </tbody>

    </table>

  </div>

</div>

<script src="js/updateDeleteAdmins.js"></script>

HTML;
}
?>
