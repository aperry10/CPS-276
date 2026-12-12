
<?php
/**
 * updateDeleteAdminsView.php — HTML shell for admin updates/deletes
 *
 * Shown when the URL is:
 * index.php?page=updateDeleteAdmins
 *
 * The table body starts empty.
 * addAdmin.js is NOT used here.
 * updateAdmins.js loads the accounts using Fetch,
 * creates editable inputs, and handles Update/Delete.
 *
 * This view does not communicate with the database.
 */

function init() {
    return <<<HTML

<div class="container mt-5">

  <h2>Update/Delete Admins</h2>

  <!-- Loading, empty, success, and error messages go here. -->
  <p id="listMessage"></p>

  <div id="adminsPanel">

    <table class="table table-striped table-bordered"
           id="adminsTable" data-mode="update">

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

      <!-- JavaScript fills this tbody with editable inputs and buttons. -->
      <tbody id="adminsTableBody">
      </tbody>

    </table>

  </div>

</div>

<script src="js/updateAdmins.js"></script>

HTML;
}
?>
