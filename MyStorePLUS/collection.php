<!--file name:collection.php-->
<!--Correct file name.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Your Secondhand Product - MyStore</title>
    <link rel="stylesheet" href="theme/style.css">
    
 
    <style>
        body { font-family: Arial, sans-serif; }
            h1 {
      color: blue;
      font-size: 35px;
    }
    </style>
</head>
<br>
<body>
<div class="container">
	<div id="feature">
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="genre.php?genre=arpg">ARPG</a></li>
            <li><a href="genre.php?genre=openworldactionadventure">Open World Action-Adventure</a></li>
            <li><a href="collection.php">Submit Your Secondhand Product</a></li>
        </ul>
    </nav>
</div>
<hr>

<div class="contact-box">
    <h1 class="highlight">Submit Your Secondhand Product</h1><!--Level 1 heading.-->

    <form method="POST" action="submit.php" id="productForm" >
        <!-- User information. -->
        <fieldset>
            <legend>Personal Information</legend>
            <label class="required">First Name: 
                <input type="text" name="fname" required><!--Asterisk on required tags and attributes.-->
            </label><br><br>
            <label class="required">Last Name: 
                <input type="text" name="lname" required>
            </label><br><br>
            <label class="required">Email: 
                <input type="email" name="email" required>
            </label><br><br>
            <label>Submitted before?
                <input type="radio" name="submitted" value="yes" checked> Yes
                <input type="radio" name="submitted" value="no"> No
            </label>
        </fieldset>

        
        <fieldset>
            <legend>Product Information</legend>
            <label class="required">Product Name: <!--Product name.-->
                <input type="text" name="product_name" required>
            </label><br><br>
            <label class="required">Description: <!--Product description.-->
                <textarea name="description" rows="4" required></textarea>
            </label><br><br>
            <label class="required">Price : <!--Pricing.-->
                <input type="number" name="pricing" min="0" step="0.01" required>
            </label><br><br>
            <label class="required">Genre:<!--Dropdown box for genre selection.-->
                <select name="genre" required>
                    <option value="">-- Select Genre --</option>
                    <option value="arpg">ARPG (Action Role-Playing Game)</option>
                    <option value="openworldactionadventure">Open World Action-Adventure</option>
                </select>
            </label><br><br>
            <label class="required">
                <input type="checkbox" name="terms" required> <!--T&C checkbox.-->
                I have read the terms and conditions
            </label>
        </fieldset>

        <!-- Search tags.-->
        <fieldset>
            <legend>Search Tags <span class="required"></span></legend>
            <div id="tags-container"></div><br>
            <button type="button" onclick="addTag()">Add Tag</button>
        </fieldset>

        <!-- Reviews -->
        <fieldset>
            <legend>Reviews (must contain "x out of 5 stars")</legend>
            <div id="reviews-container"></div>
            <button type="button" onclick="addReview()">Add Review</button>
        </fieldset>

        <!-- Picture -->
        <fieldset>
            <legend>Product Pictures <span class="required"></span></legend>
            <div id="pictures-container"></div><br>
            <button type="button" onclick="addPicture()">Add Picture URL</button>
        </fieldset>

        <!--URL -->
        <fieldset>
            <legend>Product Website <span class="required"></span></legend>
            <label class="required">Official URL:
                <input type="url" name="url" required placeholder="https://example.com">
            </label>
        </fieldset>

        <div class="error" id="errorMsg"></div>
        <div style="text-align: center;">
            <button type="submit">Submit Product</button><!--Submit and clear button.-->
            <button type="reset" onclick="resetForm()">Clear Form</button>
        </div>
    </form>
</div>
</div>

<script>
//Buttons to add search tags.
//Buttons to delete search tags.
function addTag() {
    const container = document.getElementById("tags-container");
    const div = document.createElement("div");
    div.className = "field-group";
    div.innerHTML = `
        <input type="text" name="tags[]"  required placeholder="e.g. RPG, Action">
        <button type="button" onclick="removeItem(this, updateTagButtons)">Delete</button>
    `;
    container.appendChild(div);
    updateTagButtons();
}

function addReview() {
    const container = document.getElementById("reviews-container");
    const div = document.createElement("div");
    div.className = "field-group";
    div.innerHTML = `
        <textarea name="reviews[]" rows="3" required 
                  placeholder='e.g. "4.5 out of 5 stars - Amazing gameplay!"'></textarea>
				  
        <button type="button" onclick="removeItem(this)">Delete</button>
    `;
    container.appendChild(div);
}

function addPicture() {
    const container = document.getElementById("pictures-container");
    const div = document.createElement("div");
    div.className = "field-group";
    div.innerHTML = `
        <input type="url" name="pictures[]" required 
               placeholder="https://example.com/game-cover.webp">
        <button type="button" onclick="removeItem(this, updatePictureButtons)">Delete</button>
    `;
    container.appendChild(div);
    updatePictureButtons();
}

function removeItem(btn, callback) {
    btn.parentElement.remove();
    if (callback) callback();
}
//No delete button for last remaining search tag.
function updateTagButtons() {
    const buttons = document.querySelectorAll("#tags-container .field-group button");
    buttons.forEach(b => b.style.display = buttons.length <= 1 ? 'none' : 'inline');
}

function updatePictureButtons() {
    const buttons = document.querySelectorAll("#pictures-container .field-group button");
    buttons.forEach(b => b.style.display = buttons.length <= 1 ? 'none' : 'inline');
}


function resetForm() {
    setTimeout(() => {
        ["tags", "reviews", "pictures"].forEach(id => {
            document.getElementById(id + "-container").innerHTML = "";
        });
        addTag();
        addPicture();
        updateTagButtons();
        updatePictureButtons();
    }, 10);
}


document.getElementById("productForm").addEventListener("submit", function(e) {
    const reviews = document.querySelectorAll("textarea[name='reviews[]']");
    const errorMsg = document.getElementById("errorMsg");
    let error = "";

    // Check for phrase 'x out of 5 stars'. 
	//x can be of single decimal place.

    const regex = /\b([0-4](\.\d)?|5(\.0)?)\s*out\s+of\s+5\s+stars\b/i;
//Exception when there are no reviews, i.e., can submit.
    for (let i = 0; i < reviews.length; i++) {
        const text = reviews[i].value.trim();
//Form not submitting if phrase missing or other error
//Error message if phrase missing, non-numeric or empty.
        if (text && !regex.test(text)) {
            error = `Review ${i+1}: Must contain valid rating like "4.5 out of 5 stars"`;
            break;
        }

        // Check for more than one decimal place
        if (text.match(/\.(\d{2,})/)) {
            error = `Review ${i+1}: Rating cannot have more than one decimal place`;
            break;
        }
    }

    // At least one picture
	//Asterisk on required tags and attributes.
    if (!error && !document.querySelector("input[name='pictures[]']")) {
        error = "At least one product picture URL is required.";
    }

    if (error) {
        errorMsg.textContent = error;
        e.preventDefault();
    } else {
        errorMsg.textContent = "";
    }
});

/* === Initialize on Load === */
window.onload = function() {
    addTag();
    addPicture();
    updateTagButtons();
    updatePictureButtons();
};
</script>

<hr>
<footer>
    <address>
        WANG FUMING<br>
        c3555430<br>
        c3555430@uon.edu.au<br>
        Information Technology
    </address>
</footer>

</body>
</html>