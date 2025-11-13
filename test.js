const addressbtn = document.querySelector("#addressform a") 
const addresscl = document.querySelector("#addressclose")

addressbtn.addEventListener("click" , function(event) {
    event.preventDefault();
    document.querySelector(".addressform").style.display = "flex"
})

addresscl.addEventListener("click" , function() {
    document.querySelector(".addressform").style.display = "none"
})

//--------------- slider ---------------
const rightbtn = document.querySelector(".fa-chevron-right")
const leftbtn = document.querySelector(".fa-chevron-left")
const imgNum = document.querySelectorAll(".slider-content-left-top img")
let index = 0


rightbtn.addEventListener("click", function() {
    index = index + 1
    if (index >= imgNum.length) {
        index = 0;
    }
    document.querySelector(".slider-content-left-top").style.right = index * 100 + "%"
})

leftbtn.addEventListener("click", function() {
    index = index - 1
    if (index < 0) {
        index = imgNum.length -1
    }
    document.querySelector(".slider-content-left-top").style.right = index * 100 +"%"
})

//--------------- slider mover ---------------
const selectLi = document.querySelectorAll(".slider-content-left-bottom li")
selectLi.forEach(function(image, index){
    image.addEventListener("click", function() {
        xoaactive()
        document.querySelector(".slider-content-left-top").style.right = index * 100 +"%"
        image.classList.add("active")
    })
})

function xoaactive (){
    const classactive = document.querySelector(".active")
    if (classactive) {
        classactive.classList.remove("active");
    }
}

//--------------- silde auto move ---------------
function imageauto () {
    index = index + 1
    if (index >= imgNum.length) {
        index = 0
    }
    xoaactive()
    document.querySelector(".slider-content-left-top").style.right = index * 100 +"%"
    selectLi[index].classList.add("active")
}
setInterval(imageauto, 3000)

//--------------- chuyển ảnh 10 product ---------------
const rightbtnend = document.querySelector(".fa-chevron-right-end")
const leftbtnend = document.querySelector(".fa-chevron-left-end")
const imgNumend = document.querySelectorAll(".slider-product-sale-content-items")

rightbtnend.addEventListener("click", function() {
    index = index + 1;
    if (index >= imgNumend.length) {
        index = 0; 
    }
    imgNumend.forEach(function(item, i) {
        item.style.right = index * 100 + "%";
    });
});

leftbtnend.addEventListener("click", function() {
    index = index - 1;
    if (index < 0) {
        index = imgNumend.length - 1 
    }
    imgNumend.forEach(function(item, i) {
        item.style.right = index * 100 + "%"
    });
});

//--------------- login form close ---------------
const closelogin = document.querySelector("#loginclose")
const login= document.querySelector("#buttonlogin")
const loginbox = document.querySelector(".loginbox")

login.addEventListener("click" , function(event) {
    event.preventDefault();
    loginbox.style.display = "block";
})

closelogin.addEventListener("click" , function() {
    loginbox.style.display = "none"

})

//--------------- sign up form close ---------------
const closesignup = document.querySelector("#signupclose")
const signup= document.querySelector("#signupclick")
const signupbox = document.querySelector(".signup")

signup.addEventListener("click" , function(event) {
    event.preventDefault();
    loginbox.style.display="none";
    signupbox.style.display = "block";
})

closesignup.addEventListener("click" , function() {
    signupbox.style.display = "none"

})

//--------------- turnback sign up form click ---------------
const tb = document.querySelector("#turnbacksignupform")

tb.addEventListener("click", function() {
    signupbox.style.display = 'none'
    loginbox.style.display = 'block'
})


//--------------- support button ---------------
function openSP() {
    document.getElementById("mysupport").style.width = "250px";
    closeCart()
}

function closeSP() {
    document.getElementById("mysupport").style.width = "0"
}

// --------------- Forgot Password Form ---------------
const openfgp = document.querySelector("#forgotpasswordclick")
const closefgp = document.querySelector("#closeforgotpassword")
const turnbackfgp = document.querySelector("#turnbackforgogtpasswordform")
const forgotpasswordbox = document.querySelector(".forgotpassword")

openfgp.addEventListener("click", function(event) {
    event.preventDefault();
    loginbox.style.display = "none";
    forgotpasswordbox.style.display = "block";
})


closefgp.addEventListener("click", function() {
    forgotpasswordbox.style.display = "none"
})

turnbackfgp.addEventListener("click", function() {
    forgotpasswordbox.style.display = "none";
    loginbox.style.display = "block"
})

//--------------- Shopping Cart ---------------
function openCart() {
    document.getElementById("mycart").style.width = "650px";
    closeSP()
}

function closeCart() {
    document.getElementById("mycart").style.width = "0px";
}

// ---------------- Add to cart ------------
function formatCurrency(amount) {
    return amount.toLocaleString('vi-VN') + 'đ'
}

document.addEventListener("DOMContentLoaded", function() {
    let cart = []

    window.addtocart = function(itemId, itemName, itemPrice, itemImage) {
        const itemindex = cart.findIndex(item => item.id == itemId)
        if (itemindex > -1) {
            cart[itemindex].quantity += 1
        } else {
            cart.push({id:itemId, name:itemName, price: itemPrice, image:itemImage, quantity: 1})
        }
        updateCartUI()
    }


    function updateCartUI() {
        const container = document.getElementById("tbody")
        const tonggia = document.getElementById("total-amount")
        container.innerHTML = '';
        let tong = 0

        cart.forEach(item => {
            const tongitem = item.price * item.quantity;
            tong += tongitem

            container.innerHTML += `
                <tr>
                    <td> 
                        <img src = "${item.image}" alt = "${item.name}" style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                        ${item.name}
                    </td>
                    <td>${formatCurrency(item.price)}</td>
                    <td>
                        <input type = "number" min = "1" value = "${item.quantity}" onchange = "updateQuantity('${item.id}', this.value)">
                    </td>
                    <td>${formatCurrency(tongitem)}</td>
                    <td><button style="border: none; border-radius: 10px; cursor: pointer; background-color: #f7b500; width: 40px; height: 20px" onclick = "xoa('${item.id}')">Xoá</button></td>
                </tr>
            `
        })

        tonggia.textContent = formatCurrency(tong)
    }

    window.updateQuantity = function(itemId, quantity) {
        const indexitem = cart.findIndex(item => item.id == itemId) 
        if (indexitem > -1) {
            cart[indexitem].quantity = parseInt(quantity)
            updateCartUI()
        }
    }

    window.xoa = function(itemId) {
        cart = cart.filter(item => item.id !== itemId);
        updateCartUI();
    }
})

// ------------------- list xem thêm ------------\
const listtoggle = document.querySelector("#btnlist")
const xemthem = document.querySelector(".xemthemlist")
const hg = document.querySelectorAll(".xemthemlist .item")
console.log(listtoggle)
console.log(xemthem)
console.log(hg)

listtoggle.addEventListener("click", function(event) {
    event.preventDefault();

    if (xemthem.style.display == "none" || xemthem.style.display == "") {
        xemthem.style.display = "block"
        hg.forEach(item => item.style.display = "block")
        listtoggle.innerHTML = "Thu gọn <i class='fa-solid fa-angle-up'></i>"
    } else {
        xemthem.style.display = "none"
        hg.forEach(item => item.style.display = "none")
        listtoggle.innerHTML = "Xem thêm <i class='fa-solid fa-angle-down'></i>"
    }
})
