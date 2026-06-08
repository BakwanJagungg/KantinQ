const signUpButton = document.getElementById('signUp');
const signInButton = document.getElementById('signIn');
const container = document.getElementById('container');

const customerBtn = document.getElementById('customerBtn');
const sellerBtn = document.getElementById('sellerBtn');

const signinTitle = document.getElementById('signinTitle');
const signupTitle = document.getElementById('signupTitle');

const sellerPhone = document.getElementById('sellerPhone');
const storeName = document.getElementById('storeName');

const loginForm = document.getElementById('loginForm');
const registerRole = document.getElementById('registerRole');

// Tangkap input hidden loginType yang baru
const loginType = document.getElementById('loginType');

signUpButton.addEventListener('click', () => {
  container.classList.add("right-panel-active");
});

signInButton.addEventListener('click', () => {
  container.classList.remove("right-panel-active");
});

customerBtn.addEventListener('click', () => {
  customerBtn.classList.add('active');
  sellerBtn.classList.remove('active');

  signinTitle.innerText = 'Customer Login';
  signupTitle.innerText = 'Create Customer Account';
  
  if(loginForm) loginForm.action = '/login'; 
  if(registerRole) registerRole.value = 'customer';
  
  // Ubah value loginType jadi customer
  if(loginType) loginType.value = 'customer'; 

  if(sellerPhone) {
      sellerPhone.style.display = 'none';
      sellerPhone.required = false;
  }
  if(storeName) {
      storeName.style.display = 'none';
      storeName.required = false;
  }
});

sellerBtn.addEventListener('click', () => {
  sellerBtn.classList.add('active');
  customerBtn.classList.remove('active');

  signinTitle.innerText = 'Seller Login';
  signupTitle.innerText = 'Create Seller Account';
  
  if(loginForm) loginForm.action = '/seller-login'; 
  if(registerRole) registerRole.value = 'seller';
  
  // Ubah value loginType jadi seller
  if(loginType) loginType.value = 'seller'; 

  if(sellerPhone) {
      sellerPhone.style.display = 'block';
      sellerPhone.required = true;
  }
  if(storeName) {
      storeName.style.display = 'block';
      storeName.required = true;
  }
});