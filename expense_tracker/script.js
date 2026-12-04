
const transactionForm = document.querySelector("#transactionForm");
const descriptionInput = document.querySelector("#description");
const amountInput = document.querySelector("#amount");
const typeInput = document.querySelector("#type");

const balanceDisplay = document.querySelector("#balance");
const incomeDisplay = document.querySelector("#income");
const expenseDisplay = document.querySelector("#expense");
const transactionList = document.querySelector("#transactionList");

// Load saved transactions
let transactions = JSON.parse(localStorage.getItem("transactions")) || [];

// Save transactions
const saveTransactions = () => {
    localStorage.setItem("transactions", JSON.stringify(transactions));
};

// Format amount in Indian Rupees
const formatCurrency = (amount) => {
    return new Intl.NumberFormat("en-IN", {
        style: "currency",
        currency: "INR"
    }).format(amount);
};

// Update balance and summary
const updateSummary = () => {
    const income = transactions
        .filter(item => item.type === "income")
        .reduce((total, item) => total + item.amount, 0);

    const expense = transactions
        .filter(item => item.type === "expense")
        .reduce((total, item) => total + item.amount, 0);

    const balance = income - expense;

    balanceDisplay.textContent = formatCurrency(balance);
    incomeDisplay.textContent = formatCurrency(income);
    expenseDisplay.textContent = formatCurrency(expense);
};

// Display transactions
const displayTransactions = () => {
    transactionList.innerHTML = "";

    transactions.forEach((transaction, index) => {
        const li = document.createElement("li");

        li.innerHTML = `
            <div class="transaction-info">
                <strong>${transaction.description}</strong>
                <small>${transaction.type}</small>
            </div>

            <span class="${transaction.type}-text">
                ${transaction.type === "income" ? "+" : "-"}
                ${formatCurrency(transaction.amount)}
            </span>

            <button class="delete-btn" data-index="${index}">
                Delete
            </button>
        `;

        transactionList.appendChild(li);
    });
};

// Add new transaction
transactionForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const description = descriptionInput.value.trim();
    const amount = Number(amountInput.value);
    const type = typeInput.value;

    if (!description || !Number.isFinite(amount) || amount <= 0) {
        alert("Please enter a valid description and amount.");
        return;
    }

    const transaction = {
        id: Date.now(),
        description,
        amount,
        type
    };

    transactions.push(transaction);

    saveTransactions();
    updateSummary();
    displayTransactions();

    transactionForm.reset();
});

// Delete transaction using event delegation
transactionList.addEventListener("click", (event) => {
    if (event.target.classList.contains("delete-btn")) {
        const index = Number(event.target.dataset.index);

        transactions.splice(index, 1);

        saveTransactions();
        updateSummary();
        displayTransactions();
    }
});

// Load saved data when page opens
updateSummary();
displayTransactions();
