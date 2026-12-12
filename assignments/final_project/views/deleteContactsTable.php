
<?php
/**
 * deleteContactsTable.php
 *
 * Displays all contacts in an editable table.
 * JavaScript loads the records and handles Update/Delete.
 */

function init() {
    return <<<HTML

<div class="container mt-5">

  <h2>Update or Delete Contact</h2>

  <p id="listMessage"></p>

  <div id="contactsPanel">

    <table class="table table-striped table-bordered"
           id="contactsTable"
           data-mode="update">

      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Address</th>
          <th>City</th>
          <th>State</th>
          <th>Zip</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Update</th>
          <th>Delete</th>
        </tr>
      </thead>

      <tbody id="contactsTableBody">
      </tbody>

    </table>

  </div>

</div>

<script src="js/updateDeleteContacts.js"></script>

HTML;
}
?>
