// Start Global Variables
console.log("working");
let inputsContainer = document.getElementById('row-container');
console.log(inputsContainer);
let addButton = document.getElementById('add-more');
let rowCount = 1;
// End Global Variables
function addNewRow() {
    let newRow = document.createElement('div');
    newRow.className = 'row-holder';
    newRow.innerHTML = `
        <input type="text" name="user[${rowCount}][name]" placeholder="Enter Your Name">
        <input type="text" name="user[${rowCount}][country]" placeholder="Enter Your Country">
        <input type="text" name="user[${rowCount}][gender]" placeholder="Enter Your Gender">
        <br><br>
    `;
    rowCount++;
    inputsContainer.appendChild(newRow);
}
addButton.onclick = addNewRow;