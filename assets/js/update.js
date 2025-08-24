// Start Global Variables
let inputsContainer = document.getElementById('row-container');
let mainInputHolder = document.getElementsByClassName('row-holder')[0];
let addButton = document.getElementById('add-more');
let mainOffset = document.body.dataset.mainOffset;
let requestOffset = +mainOffset + 1;
let increasable = true;
let rowCount = 1;
// Inner - Start Link Paths
let httpHost = document.body.dataset.httpHost;
let scriptName = document.body.dataset.scriptName;
let fileName = document.body.dataset.fileName;
let fetchLink = `https://${httpHost}${scriptName}`.replace(fileName, 'api/update.php');
// Inner - End Link Paths
// End Global Variables
// Start Functions
function addMore() {
    let newRow = document.createElement('div');
    newRow.className = 'row-holder';
    fetch(fetchLink, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(
            {
                "edit_offset": requestOffset
            }
        )
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);
        newRow.innerHTML = `
            <input type="hidden" name="user[${rowCount}][id]" placeholder="Enter Your Name" value="${data.userdata.id}">
            <input type="text" name="user[${rowCount}][name]" placeholder="Enter Your Name" value="${data.userdata.name}">
            <input type="text" name="user[${rowCount}][country]" placeholder="Enter Your Country" value="${data.userdata.country}">
            <input type="text" name="user[${rowCount}][gender]" placeholder="Enter Your Gender" value="${data.userdata.gender}">
            <br><br>
        `;
        console.log("This is the main offset: " + mainOffset);
        if (mainOffset != data.firstid - 1) {
            if (requestOffset == data.firstid - 1) {
                addButton.disabled = true;
            }
        } else if (requestOffset == data.maxid - 1) {
            addButton.disabled = true;
        }
        requestOffset > mainOffset ? inputsContainer.appendChild(newRow) : inputsContainer.prepend(newRow);
        rowCount++;

        if (requestOffset != data.maxid - 1 && increasable) {
            requestOffset++;
        } else {
            if (increasable) {
                requestOffset = mainOffset;
                increasable = false;
            }
            requestOffset--;
        }
    })
    .catch(error => console.log({Error: error}));
}
if (addButton) {
    addButton.onclick = addMore;
}
// End Functions