<template>
  <div class="modal-back">
    <div class="cssload-loader">
      <div class="cssload-one"></div>
      <div class="cssload-two"></div>
      <div class="cssload-three"></div>
    </div>
  </div>
</template>

<style scoped lang="scss">
/* Loader */
.modal-back{
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  background-color: rgba(0, 0, 0, 0.3);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

@keyframes cssload-rotate-one {
  0% { transform: rotateX(-35deg) rotateY(-35deg) rotateZ(0deg); }
  100% { transform: rotateX(-35deg) rotateY(-35deg) rotateZ(360deg); }
}
@keyframes cssload-rotate-two {
  0% { transform: rotateX(-35deg) rotateY(35deg) rotateZ(150deg); }
  100% { transform: rotateX(-35deg) rotateY(35deg) rotateZ(510deg); }
}
@keyframes cssload-rotate-three {
  0% { transform: rotateX(50deg) rotateY(0deg) rotateZ(250deg); }
  100% { transform: rotateX(50deg) rotateY(0deg) rotateZ(610deg); }
}

.cssload-loader {
  position: relative;
  width: 130px;
  height: 130px;
  * {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
  }
  :nth-child(1) {
    animation: cssload-rotate-one 0.8s linear infinite;
    border-top: 6px solid rgb(255, 255, 130);
  }
  :nth-child(2) {
    animation: cssload-rotate-two 0.8s linear infinite;
    border-top: 6px solid rgb(110, 255, 150);
  }
  :nth-child(3) {
    animation: cssload-rotate-three 0.8s linear infinite;
    border-top: 7px solid rgb(255, 115, 115);
  }
}
</style>