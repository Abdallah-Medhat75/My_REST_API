// Start Global Variables
let usersTable = document.getElementsByTagName('table')[0];
let singleDeletorAnchors = [...document.getElementsByClassName('singleDeletor')];
let operationsDiv = document.getElementById('operations');
let deleteButton = document.getElementById('operations').children[0];
let editingButton = document.getElementById('operations').children[1];
let deletingAnchor = document.getElementById('deletor');
let editingAnchor = document.getElementById('editor');
let headRow = document.querySelector('table thead tr');
let bodyRows = [...document.querySelectorAll('table tbody tr')];
// Inner - Start Flags
let editing = true;
let deleting = true;
// Inner - End Flags
// Inner - Start Links
let httpHost = document.body.dataset.httpHost;
let scriptName = document.body.dataset.scriptName;
let fileName = document.body.dataset.fileName;
let deleteLink = `https://${httpHost}${scriptName}`.replace(fileName, 'api/delete.php?sep=1');
let editLink = `https://${httpHost}${scriptName}`.replace(fileName, 'edit.php?noRows=1');
// Inner - End Links
// End Global Variables
// Start Functions
deletingAnchor.onclick = function () {
    return confirm("Are you sure you want to delete All Data ?");
}
if (singleDeletorAnchors) {
    for (let i = 0; i < singleDeletorAnchors.length; ++i) {
        console.log(singleDeletorAnchors);
        singleDeletorAnchors[i].onclick = function () {
            return confirm(`Are you sure you want to Delete ${singleDeletorAnchors[i].dataset.username}'s data ?`);
        }
    }
}
function checkBoxesSwitch(anchor) {
    let checkBoxes = [...document.querySelectorAll('table tbody tr input[type="checkbox"]')];
    let idRows = [...document.getElementsByClassName('idHolders')];
    for (let i = 0; i < checkBoxes.length; ++i) {
        checkBoxes[i].onchange = function () {
            if (checkBoxes[i].className == '') {
                checkBoxes[i].className = "checked";
                anchor.href += `&ids[]=${idRows[i].textContent}`;
            } else {
                checkBoxes[i].className = '';
                anchor.href = anchor.href.replace(`&ids[]=${idRows[i].textContent}`, '');
            }
        }
    }
}
deleteButton.onclick = function () {
    if (deleting) {
        headRow.insertAdjacentHTML('afterbegin', '<th>Check</th>');
        bodyRows.forEach(row => {
            row.insertAdjacentHTML('afterbegin', '<td><input type="checkbox"></td>');
        });
        let deletingSpecAnchor = document.createElement('a');
        deletingSpecAnchor.id = 'createdAnchor';
        deletingSpecAnchor.href = deleteLink;
        deletingSpecAnchor.textContent = 'Confirm Deleting';
        operationsDiv.appendChild(deletingSpecAnchor);
        checkBoxesSwitch(deletingSpecAnchor);
        deleting = false;
        return;
    }
    headRow.firstElementChild.remove();
    bodyRows.forEach(row => {
        row.firstElementChild.remove();
    });
    operationsDiv.lastElementChild.remove();
    deleting = true;
}
editingButton.onclick = function () {
    if (editing) {
        headRow.insertAdjacentHTML('afterbegin', '<th>Check</th>');
        bodyRows.forEach(row => {
            row.insertAdjacentHTML('afterbegin', '<td><input type="checkbox"></td>');
        });
        let editingSpecAnchor = document.createElement('a');
        editingSpecAnchor.id = 'createdAnchor';
        editingSpecAnchor.href = editLink;
        editingSpecAnchor.textContent = 'Confirm Editing';
        operationsDiv.appendChild(editingSpecAnchor);
        checkBoxesSwitch(editingSpecAnchor);
        editing = false;
        return;
    }
    headRow.firstElementChild.remove();
    bodyRows.forEach(row => {
        row.firstElementChild.remove();
    });
    operationsDiv.lastElementChild.remove();
    editing = true;
}
// End Functions