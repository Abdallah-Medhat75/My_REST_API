<h1>A REST API with Many Features</h1>
<p>This API's Feature Mainly-Based On Specific DOM manipulations, Means you need at least to know the DOM well and made any pages or Project with it</p>
<h2>Some of The Features: </h2>
<ol>
    <li>Clicking On " More Row " on the index.php, the adding Page, so you can insert more than one row in one time, instead of adding one by one</li>
    <ul>
        <li>You will find inputs name=user[0][name], ya input can send arrays in the request if you put the Array Brackets in the name [] which is a very important to detail to do better UX, but for somereason that info is not shown in most tutorials</li>
    </ul>
    <li>Selecting Only The Data to be Deleted or Edited: </li>
    <ul>
        <li>In the show.php, you will find 2 buttons, called Delete Select and Edit Select, if you clicked on them and anchor called " Confirm Deleting " or " Confirm Editing Will Appear "</li>
        <li>In Addition To, You will find a new column inserted in the beginning of the table, called Check, that's the checkboxes that will check the ids you want to send</li>
        <li>And Once you click Confirm Deleting or Confirm Editing, the ids checked will be sent to the API if it's Confirm Deleting, or it will be sent to the edit.php to make you edit them</li>
    </ul>
</ol>
<h2>Things Wanted to be edited or added in the feature</h2>
<ol>
    <li>Making The Code more cleaner and the logic work without flags or anything like this as possible</li>
    <li>Adding Feature to delete or edit the NOT selected id</li>
</ol>