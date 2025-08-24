/* insertBefore Based */


// Start Global Variables
let inputsContainer = document.getElementById('row-container');
let mainInputHolder = document.getElementsByClassName('row-holder')[0];
let addButton = document.getElementById('add-more');
let mainID = document.body.dataset.main;
let requestID = ++document.body.dataset.main;
let initialOffset = false;
let mainOffset;
let rowCount = 1;
// End Global Variables
// Start Functions
function addMore() {
    let newRow = document.createElement('div');
    newRow.className = 'row-holder';
    fetch(`https://localhost/postArray/api_based/api/update.php?edit_offset=${requestID}`, {
        method: 'POST',
        header: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);
        newRow.innerHTML = `
            <input type="text" name="user[${rowCount}][id]" placeholder="Enter Your Name" value="${data.userdata.id}">
            <input type="text" name="user[${rowCount}][name]" placeholder="Enter Your Name" value="${data.userdata.name}">
            <input type="text" name="user[${rowCount}][country]" placeholder="Enter Your Country" value="${data.userdata.country}">
            <input type="text" name="user[${rowCount}][gender]" placeholder="Enter Your Gender" value="${data.userdata.gender}">
            <br><br>
        `;
        if (!initialOffset) {
            mainOffset = data.offset;
            initialOffset = true;
        }

        if (mainID != data.firstid) {
            if (data.offset == mainOffset - 2) {
                addButton.disabled = true;
            }
        } else if (requestID == data.maxid) {
            addButton.disabled = true;
        }

        requestID > mainOffset ? inputsContainer.appendChild(newRow) : inputsContainer.insertBefore(newRow, mainInputHolder);
        rowCount++;

        requestID != data.maxid ? requestID++ : requestID = data.firstid;
    })
    .catch(error => console.log("Error: ", error));
}
addButton.onclick = addMore;
// End Functions