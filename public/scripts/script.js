(function() {
	// let installEvent = null;
	// let installButton = document.getElementById("install");
	// let enableButton = document.getElementById("enable");

	// enableButton.addEventListener("click", function() {
	// 	this.disabled = true;
	// 	startPwa(true);
	// });

	// if (localStorage["pwa-enabled"]) {
	// 	startPwa();
	// }

	// function startPwa(firstStart) {
	// 	localStorage["pwa-enabled"] = true;

	// 	if (firstStart) {
	// 		location.reload();
	// 	}

	// 	window.addEventListener("load", () => {
	// 		navigator.serviceWorker.register("/mcbank/client/public/scripts/service-worker.js")
	// 		.then(registration => {
	// 			console.log("Service Worker is registered", registration);
	// 			enableButton.parentNode.remove();
	// 		})
	// 		.catch(err => {
	// 			console.error("Registration failed:", err);
	// 		});
	// 	});

	// 	window.addEventListener("beforeinstallprompt", (e) => {
	// 		e.preventDefault();
	// 		console.log("Ready to install...");
	// 		installEvent = e;
	// 		document.getElementById("install").style.display = "initial";
	// 	});

	// 	setTimeout(cacheLinks, 500);

	// 	function cacheLinks() {
	// 		caches.open("pwa").then(function(cache) {
	// 			let linksFound = [];
	// 			document.querySelectorAll("a").forEach(function(a) {
	// 				linksFound.push(a.href);
	// 			});

	// 			cache.addAll(linksFound);
	// 		});
	// 	}

	// 	if(installButton) {
	// 		installButton.addEventListener("click", function() {
	// 			installEvent.prompt();
	// 		});
	// 	}
	// }


	// function ajax() {
	//   if (str == "") {
	//     document.getElementById("txtHint").innerHTML = "";
	//     return;
	//   } else {
	//     var xmlhttp = new XMLHttpRequest();
	//     xmlhttp.onreadystatechange = function() {
	//       if (this.readyState == 4 && this.status == 200) {
	//         document.getElementById("txtHint").innerHTML = this.responseText;
	//       }
	//     };
	//     xmlhttp.open("GET","getuser.php?q="+str,true);
	//     xmlhttp.send();
	//   }
	// }

	
	const forms = document.querySelectorAll('.needs-validation')
	Array.from(forms).forEach(form => {
		form.addEventListener('submit', event => {
			if (!form.checkValidity()) {
				event.preventDefault()
				event.stopPropagation()
			}

			form.classList.add('was-validated')
		}, false)
	})
})()


$(function() {

	$("#transactionsHistory tbody tr").click(function(e) {
		let $this = this;
		let transitionID = $this.children[0].getInnerHTML();
		let $modal = $('#printReceipt');
		let $table = $modal.find("table");

		$.get('./api/getTransactionHistory.php', {id:transitionID}, function(data, textStatus, jqXHR) {
			let obj = JSON.parse(data);

			$modal.find("#r_number")[0].innerText = obj['transactionID'];

			$table[0].children[0].children[0].children[1].innerText = obj['transactionID'];
			$table[0].children[0].children[1].children[1].innerText = obj['senderAccountNumber'];
			$table[0].children[0].children[2].children[1].innerText = obj['receiverAccountNumber'];
			$table[0].children[0].children[3].children[1].innerText = `K${obj['transferAmount']}`;
			$table[0].children[0].children[4].children[1].innerText = obj['description'];
			let date = new Date(obj['dateCreated']);
			$table[0].children[0].children[5].children[1].innerText = `${date.toDateString()} ${date.toLocaleTimeString()}`;
		});

		$modal.modal('show');
		// $modal.on('shown.bs.modal', function () {
		// });

	});

	$(".deleteAccountBtn").click(function(e) {
		e.preventDefault();
		let $this = this;
		let $modal = $('#deleteAccountModal');
		let $btn = $modal.find(".confirm");
		
		$btn.click(function(e) {
			location.href = `${$this.href}`;
		});

		$modal.modal('show');
		// $modal.on('shown.bs.modal', function () {
		// });
	});
});