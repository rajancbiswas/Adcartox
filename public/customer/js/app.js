
/* search product */
const site_url = "http://localhost/adcartox/";

$("body").on("keyup","#search", function(){

	let text = $("#search").val();
	console.log(text);

	if (text.length > 0) {
		$.ajax({
			data: {search:text},
			url : site_url + "search-product",
			method: 'post',
			beforSend : function(request){
				return request.setRequestHeader('X-CSRF-TOKEN',("meta[name='csrf-token']"))
			},

			success:function(result){
				$("#searchProducts").html(result);

			}
		});

	} 

	if (text.length < 1) $("#searchProducts").html(""); 
	
});
		
    function search_result_show(){
        $("#searchProducts").slideDown();

    }

    function search_result_hide(){
        $("#searchProducts").slideUp();
    }


//Cookies
const cookieBox = document.querySelector(".cookies-wrapper"),
  buttons = document.querySelectorAll(".button");

const executeCodes = () => {
  //if cookie contains codinglab it will be returned and below of this code will not run
  if (document.cookie.includes("MatrixAio")) return;
  cookieBox.classList.add("show");

  buttons.forEach((button) => {
    button.addEventListener("click", () => {
      cookieBox.classList.remove("show");

      //if button has acceptBtn id
      if (button.id == "acceptBtn") {
        //set cookies for 1 month. 60 = 1 min, 60 = 1 hours, 24 = 1 day, 30 = 30 days
        document.cookie = "cookieBy= MatrixAio; max-age=" + 60 * 60 * 24 * 30;
      }
    });
  });
};

//executeCodes function will be called on webpage load
window.addEventListener("load", executeCodes);
// =====================Cookies---------------------


const rangeInput = document.querySelectorAll(".range-input input"),
	priceInput = document.querySelectorAll(".price-input input"),
	range = document.querySelector(".slider .progress");
let priceGap = 300;

priceInput.forEach((input) => {
	input.addEventListener("input", (e) => {
		let minPrice = parseInt(priceInput[0].value),
			maxPrice = parseInt(priceInput[1].value);

		if (maxPrice - minPrice >= priceGap && maxPrice <= rangeInput[1].max) {
			if (e.target.className === "input-min") {
				rangeInput[0].value = minPrice;
				range.style.left = (minPrice / rangeInput[0].max) * 100 + "%";
			} else {
				rangeInput[1].value = maxPrice;
				range.style.right = 100 - (maxPrice / rangeInput[1].max) * 100 + "%";
			}
		}
	});
});

rangeInput.forEach((input) => {
	input.addEventListener("input", (e) => {
		let minVal = parseInt(rangeInput[0].value),
			maxVal = parseInt(rangeInput[1].value);

		if (maxVal - minVal < priceGap) {
			if (e.target.className === "range-min") {
				rangeInput[0].value = maxVal - priceGap;
			} else {
				rangeInput[1].value = minVal + priceGap;
			}
		} else {
			priceInput[0].value = minVal;
			priceInput[1].value = maxVal;
			range.style.left = (minVal / rangeInput[0].max) * 100 + "%";
			range.style.right = 100 - (maxVal / rangeInput[1].max) * 100 + "%";
		}
	});
});

// sidebar product category
document.addEventListener("DOMContentLoaded", function () {
	document.querySelectorAll(".sidebar .nav-link").forEach(function (element) {
		element.addEventListener("click", function (e) {
			let nextEl = element.nextElementSibling;

			if (nextEl) {
				e.preventDefault();
				let mycollapse = new bootstrap.Collapse(nextEl);

				if (nextEl.classList.contains("show")) {
					mycollapse.hide();
				} else {
					mycollapse.show();
				}
			}
		}); // addEventListener
	}); // forEach
});
// DOMContentLoaded  end


//Multi Form Process
const prevBtns = document.querySelectorAll(".btn-prev");
const nextBtns = document.querySelectorAll(".btn-next");
const progress = document.getElementById("progress");
const formSteps = document.querySelectorAll(".form-step");
const progressSteps = document.querySelectorAll(".progress-step");

let formStepsNum = 0;

nextBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    formStepsNum++;
    updateFormSteps();
    updateProgressbar();
  });
});

prevBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    formStepsNum--;
    updateFormSteps();
    updateProgressbar();
  });
});

function updateFormSteps() {
  formSteps.forEach((formStep) => {
    formStep.classList.contains("form-step-active") &&
      formStep.classList.remove("form-step-active");
  });

  formSteps[formStepsNum].classList.add("form-step-active");
}

function updateProgressbar() {
  progressSteps.forEach((progressStep, idx) => {
    if (idx < formStepsNum + 1) {
      progressStep.classList.add("progress-step-active");
    } else {
      progressStep.classList.remove("progress-step-active");
    }
  });

  const progressActive = document.querySelectorAll(".progress-step-active");

  progress.style.width =
    ((progressActive.length - 1) / (progressSteps.length - 1)) * 100 + "%";
}
// End Multi Form Process

// faq
const faqs = document.querySelectorAll(".faq"); 
faqs.forEach((faq) => {
	faq.addEventListener("click", () => {
		faq.classList.toggle("active");
	});
});

const questions = document.querySelectorAll(".question");

questions.forEach(function (question) {
	const btn = question.querySelector(".question");
	btn.addEventListener("click", function () {
		questions.forEach(function (item) {
			if (item !== question) {
				item.classList.remove("active");
			}
		});
		question.classList.toggle("active");
	});
});

// end FAQ

// ToggleBAR START
let btn = document.querySelector(".toggle");
const categories = document.querySelector(".category");

btn.addEventListener("click", (e) => {
	btn.classList.toggle("active");
	categories.classList.toggle("active");
    // e.preventDefault;

});
document.addEventListener("click",  (e) => {
	if (!btn.contains(e.target) && !categories.contains(e.target)){ 
		categories.classList.remove("active");
	}
});



// ====Dropdown from  item and list item
const catItemA = document.querySelectorAll(".category .category_ul .cat_item ");

catItemA.forEach( (quuestion) =>{
	
	const bttn = quuestion.querySelector(".category .category_ul .cat_item a");
	bttn.addEventListener("click",  () => {
		 

		catItemA.forEach( (item) => {
			if (item !== quuestion) {
				item.classList.remove("active");
			}
		});
		quuestion.classList.toggle("active");
	});
});

// end Dropdown===============================


// =====START App Bar =======


const appAccount = document.querySelector(".app-account");
const appUserProfile = document.querySelector(".app-user-profile");
appAccount.addEventListener("click",  () => {
	
    appAccount.classList.toggle("active");
    appUserProfile.classList.toggle("active");


})

// Hide Click Document
document.addEventListener("click",  (e) => {
	if (!appAccount.contains(e.target) && !appUserProfile.contains(e.target)){ 
		 appUserProfile.classList.remove("active");
	}
});

// =====================End App Click===============

// =====START Notification Count =======


const notifyBtn = document.querySelector(".notify-btn");
const notifyBar = document.querySelector(".notify-bar");
notifyBtn.addEventListener("click",  () => {
	
    notifyBtn.classList.toggle("active");
    notifyBar.classList.toggle("active");


})

// Hide Click Document
document.addEventListener("click",  (e) => {
	if (!notifyBtn.contains(e.target) && !notifyBar.contains(e.target)){ 
		 notifyBar.classList.remove("active");
	}
});

// =====================End Notification Click===============


// =====START Cart Amount =======


const cartAmount = document.querySelector(".cart-amount");
const cartItemBar = document.querySelector(".cart-item-bar");
cartAmount.addEventListener("click",  () => {
	
    cartAmount.classList.toggle("active");
    cartItemBar.classList.toggle("active");


})

// Hide Click Document
document.addEventListener("click",  (e) => {
	if (!cartAmount.contains(e.target) && !cartItemBar.contains(e.target)){ 
		 cartItemBar.classList.remove("active");
	}
});

// =====================End Cart Amount Click===============

// =====START Favourite Heart Counter =======


const heartBtn = document.querySelector(".heart-btn");
const heartCounter = document.querySelector(".heart-counter");
heartBtn.addEventListener("click",  () => {
	
    heartBtn.classList.toggle("active");
    heartCounter.classList.toggle("active");


})

// Hide Click Document
document.addEventListener("click",  (e) => {
	if (!heartBtn.contains(e.target) && !heartCounter.contains(e.target)){ 
		 heartCounter.classList.remove("active");
	}
});

// =====================End Favourite Heart Counter Click===============

// ================= Product Modal Popup========

const imgContainers = document.querySelectorAll(".main-img-viewer");

imgContainers.forEach((container) => {
	const imgContainer = container.querySelector(".img-viewer");
	const thumbnailImages = container.querySelectorAll(".img-click img");

	document.addEventListener("DOMContentLoaded", () => {
		thumbnailImages[0].classList.toggle("active");
	});

	thumbnailImages.forEach((image) => {
		image.addEventListener("click", () => {
			imgContainer.querySelector("img").src = image.src;
			resetActiveImg(thumbnailImages);
			image.classList.toggle("active");
		});
	});

	function resetActiveImg(images) {
		images.forEach((image) => {
			image.classList.remove("active");
		});
	}
});
// =============================================================

//Popup NewsLetter
 let popupNewsletter = document.getElementById("popupNewsletter");

    // Check if the user has closed the popup before
    const isPopupClosed = localStorage.getItem("popupClosed");

    // If the popup has not been closed, show it after a delay
    if (!isPopupClosed) {
        window.addEventListener("load", () => {
            setTimeout(() => {
                popupNewsletter.style.display = "block";
            }, 1000);
        });
    }

    function closeModal() {
        popupNewsletter.style.display = "none";

        // Set a flag in localStorage to remember that the user closed the popup
        localStorage.setItem("popupClosed", "true");
    }

//Popup NewsLetter End=====================

// Left hero Swiper

var swiper = new Swiper(".leftSwiper", {
	loop: true,
	mousewheel: false,

	autoplay: {
		delay: 2000,
		disableOnInteraction: false,
		pauseOnMouseEnter: true,
	},
	pagination: {
		// el: ".swiper-pagination",
		clickable: true,
	},

	// Navigation arrows
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});
// main hero Swiper

var swiper = new Swiper(".mySwiper", {
	loop: true,
	mousewheel: false,

	autoplay: {
		delay: 3000,
		disableOnInteraction: false,
		pauseOnMouseEnter: true,
	},
	pagination: {
		el: ".swiper-pagination",
		clickable: true,
	},

	// Navigation arrows
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});

// Right hero Swiper

var swiper = new Swiper(".rightSwiper", {
	loop: true,
	mousewheel: false,

	autoplay: {
		delay: 2000,
		disableOnInteraction: false,
		pauseOnMouseEnter: true,
	},
	pagination: {
		// el: ".swiper-pagination",
		clickable: true,
	},

	// Navigation arrows
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});
// Product Slider Swiper

var swiper = new Swiper(".popularSwiper", {
	loop: true,
	mousewheel: false,
	slidesPerView: 6,
	spaceBetween: 21,
	centeredSlides: false,
	breakpoints: {
		210: {
			slidesPerView: 2,
			spaceBetween: 21,
		},

		503: {
			slidesPerView: 3,
			spaceBetween: 10,
		},
		580: {
			slidesPerView: 3,
			spaceBetween: 21,
		},

		740: {
			slidesPerView: 4,
			spaceBetween: 10,
		},
		840: {
			slidesPerView: 5,
			spaceBetween: 10,
		},
		1040: {
			slidesPerView: 5,
			spaceBetween: 21,
		},
		1126: {
			slidesPerView: 6,
			spaceBetween: 21,
		},
		1860: {
			slidesPerView: 10,
			spaceBetween: 21,
		},
	},
	autoplay: {
		delay: 8000,
		disableOnInteraction: false,
		pauseOnMouseEnter: true,
	},
	pagination: {
		// el: ".swiper-pagination",
		clickable: true,
	},

	// Navigation arrows
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});
// Product Slider Swiper

var swiper = new Swiper(".productSwiper", {
	loop: true,
	mousewheel: false,
	slidesPerView: 6,
	spaceBetween: 21,
	centeredSlides: false,
	breakpoints: {
		210: {
			slidesPerView: 2,
			spaceBetween: 21,
		},

		503: {
			slidesPerView: 3,
			spaceBetween: 10,
		},
		580: {
			slidesPerView: 3,
			spaceBetween: 21,
		},

		740: {
			slidesPerView: 4,
			spaceBetween: 10,
		},
		840: {
			slidesPerView: 5,
			spaceBetween: 10,
		},
		1040: {
			slidesPerView: 5,
			spaceBetween: 21,
		},
		1126: {
			slidesPerView: 6,
			spaceBetween: 21,
		},
		1860: {
			slidesPerView: 10,
			spaceBetween: 21,
		},
	},
	autoplay: {
		delay: 3000,
		disableOnInteraction: false,
		pauseOnMouseEnter: true,
	},
	pagination: {
		// el: ".swiper-pagination",
		clickable: true,
	},

	// Navigation arrows
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});
// Product Slider Swiper
// Product Slider Swiper

var swiper = new Swiper(".sellerSwiper", {
	loop: true,
	mousewheel: false,
	slidesPerView: 8,
	spaceBetween: 21,
	centeredSlides: false,
	breakpoints: {
		210: {
			slidesPerView: 2,
			spaceBetween: 21,
		},

		503: {
			slidesPerView: 3,
			spaceBetween: 10,
		},
		580: {
			slidesPerView: 3,
			spaceBetween: 21,
		},

		740: {
			slidesPerView: 4,
			spaceBetween: 10,
		},
		840: {
			slidesPerView: 5,
			spaceBetween: 10,
		},
		1040: {
			slidesPerView: 5,
			spaceBetween: 21,
		},
		1126: {
			slidesPerView: 8,
			spaceBetween: 21,
		},
		1826: {
			slidesPerView: 12,
			spaceBetween: 35,
		},
	},
	autoplay: {
		delay: 3000,
		disableOnInteraction: false,
		pauseOnMouseEnter: true,
	},
	pagination: {
		// el: ".swiper-pagination",
		clickable: true,
	},

	// Navigation arrows
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});
// Product Slider Swiper

var swiper = new Swiper(".flashSwiper", {
	loop: true,
	mousewheel: false,
	slidesPerView: 6,
	spaceBetween: 21,
	centeredSlides: false,

	breakpoints: {
		210: {
			slidesPerView: 2,
			spaceBetween: 21,
		},

		503: {
			slidesPerView: 3,
			spaceBetween: 10,
		},
		580: {
			slidesPerView: 3,
			spaceBetween: 21,
		},

		740: {
			slidesPerView: 4,
			spaceBetween: 10,
		},
		840: {
			slidesPerView: 5,
			spaceBetween: 10,
		},
		1040: {
			slidesPerView: 5,
			spaceBetween: 21,
		},
		1126: {
			slidesPerView: 6,
			spaceBetween: 21,
		},
	},

	autoplay: {
		delay: 2500,
		disableOnInteraction: false,
		pauseOnMouseEnter: true,
	},
	pagination: {
		// el: ".swiper-pagination",
		clickable: true,
	},

	// Navigation arrows
	navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
	},
});

jQuery(document).ready(($) => {
	$(".quantity").on("click", ".plus", function (e) {
		let $input = $(this).prev("input.qty");
		let val = parseInt($input.val());
		$input.val(val + 1).change();
	});

	$(".quantity").on("click", ".minus", function (e) {
		let $input = $(this).next("input.qty");
		var val = parseInt($input.val());
		if (val > 1) {
			$input.val(val - 1).change();
		}
	});
});

$(document).ready(function () {
	$("ul.tabs li").click(function () {
		var tab_id = $(this).attr("data-tab");

		$("ul.tabs li").removeClass("current");
		$(".tab-content").removeClass("current");

		$(this).addClass("current");
		$("#" + tab_id).addClass("current");
	});
});

$(document).ready(function () {
	$("ul.dash li").click(function () {
		var dash_id = $(this).attr("data-dash");

		$("ul.dash li").removeClass("current");
		$(".dash-content").removeClass("current");

		$(this).addClass("current");
		$("#" + dash_id).addClass("current");
	});
});

// Modal Quantity
var buttonPlus = $(".qty-btn-plus");
var buttonMinus = $(".qty-btn-minus");

var incrementPlus = buttonPlus.click(function () {
	var $n = $(this).parent(".qty-container").find(".input-qty");
	$n.val(Number($n.val()) + 1);
});

var incrementMinus = buttonMinus.click(function () {
	var $n = $(this).parent(".qty-container").find(".input-qty");
	var amount = Number($n.val());
	if (amount > 1) {
		$n.val(amount - 1);
	}
});




// PROFILE DROPDOWN
const profile = document.querySelector(".profile");
const imgProfile = profile.querySelector("img");
const dropdownProfile = profile.querySelector(".profile-link");

imgProfile.addEventListener("click", function () {
	dropdownProfile.classList.toggle("show");
});
window.addEventListener("click", function (e) {
	if (e.target !== imgProfile) {
		dropdownProfile.classList.remove("show");

	}
});


//Modal Image ZOOM====
const contaiiner = document.querySelector(".main-img-viewer .img-viewer");
const imgg = document.querySelector(".main-img-viewer .img-viewer img");
contaiiner.addEventListener("mousemove", (e) => {
	const x = e.clientX - e.target.offsetLeft;
	const y = e.clientY - e.target.offsetTop;
	
	imgg.style.transformOrigin = `${x}px ${y}px`;
	imgg.style.transform = "scale(1.2)";
});

contaiiner.addEventListener("mouseleave", (e) => {
	imgg.style.transformOrigin = "center";
	imgg.style.transform = "scale(1)";
});
//Modal Image ZOOM End====



// Scrollable product
const tabs = document.querySelectorAll(".scrollable-tabs-container a");
const rightArrow = document.querySelector(
	".scrollable-tabs-container .right-arrow svg"
);
const leftArrow = document.querySelector(
	".scrollable-tabs-container .left-arrow svg"
);
const tabsList = document.querySelector(".scrollable-tabs-container ul");
const leftArrowContainer = document.querySelector(
	".scrollable-tabs-container .left-arrow"
);
const rightArrowContainer = document.querySelector(
	".scrollable-tabs-container .right-arrow"
);

const removeAllActiveClasses = () => {
	tabs.forEach((tab) => {
		tab.classList.remove("active");
	});
};

tabs.forEach((tab) => {
	tab.addEventListener("click", () => {
		removeAllActiveClasses();
		tab.classList.add("active");
	});
});

const manageIcons = () => {
	if (tabsList.scrollLeft >= 20) {
		leftArrowContainer.classList.add("active");
	} else {
		leftArrowContainer.classList.remove("active");
	}

	let maxScrollValue = tabsList.scrollWidth - tabsList.clientWidth - 20;
	console.log("scroll width: ", tabsList.scrollWidth);
	console.log("client width: ", tabsList.clientWidth);

	if (tabsList.scrollLeft >= maxScrollValue) {
		rightArrowContainer.classList.remove("active");
	} else {
		rightArrowContainer.classList.add("active");
	}
};

rightArrow.addEventListener("click", () => {
	tabsList.scrollLeft += 200;
	manageIcons();
});

leftArrow.addEventListener("click", () => {
	tabsList.scrollLeft -= 200;
	manageIcons();
});

tabsList.addEventListener("scroll", manageIcons);

let dragging = false;

const drag = (e) => {
	if (!dragging) return;
	tabsList.classList.add("dragging");
	tabsList.scrollLeft -= e.movementX;
};

tabsList.addEventListener("mousedown", () => {
	dragging = true;
});

tabsList.addEventListener("mousemove", drag);

document.addEventListener("mouseup", () => {
	dragging = false;
	tabsList.classList.remove("dragging");
});

// Scrollable product

//upload profile pic
document.addEventListener("DOMContentLoaded", function () {
    const imgDiv = document.querySelector(".profile-pic-div");
    const img = document.querySelector("#photo");
    const file = document.querySelector("#file");
    const uploadBtn = document.querySelector("#uploadBtn");

    // If user hovers on img div
    if (imgDiv) {
        imgDiv.addEventListener("mouseenter", function () {
            uploadBtn.style.display = "block";
        });

        imgDiv.addEventListener("mouseleave", function () {
            uploadBtn.style.display = "none";
        });
    }

    // Handle file change
    if (file && img) {
        file.addEventListener("change", function () {
            // 'this' refers to the file input
            const choosedFile = this.files[0];

            if (choosedFile) {
                const reader = new FileReader();

                reader.addEventListener("load", function () {
                    img.setAttribute("src", reader.result);
                });

                reader.readAsDataURL(choosedFile);
            }
        });
    }
});










