let prev = {
  temp: 0, hum: 0, mq135: 0, mq6: 0, mq9: 0, soil: 0
};

function smooth(oldVal, newVal) {
  return Math.round((oldVal * 0.7) + (newVal * 0.3));
}

function animateValue(id, start, end, duration) {
  let startTime = null;

  function step(timestamp) {
    if (!startTime) startTime = timestamp;
    let progress = Math.min((timestamp - startTime) / duration, 1);
    let value = Math.round(start + (end - start) * progress);
    document.getElementById(id).innerText = value;
    if (progress < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}

const source = new EventSource("fetch_stream.php");

source.onmessage = function(event) {
  const d = JSON.parse(event.data);

  let t = smooth(prev.temp, d.temperature);
  let h = smooth(prev.hum, d.humidity);
  let m1 = smooth(prev.mq135, d.mq135);
  let m6 = smooth(prev.mq6, d.mq6);
  let m9 = smooth(prev.mq9, d.mq9);
  let s = smooth(prev.soil, d.soil);

  animateValue("temp", prev.temp, t, 1200);
  animateValue("hum", prev.hum, h, 1200);
  animateValue("mq135", prev.mq135, m1, 1200);
  animateValue("mq6", prev.mq6, m6, 1200);
  animateValue("mq9", prev.mq9, m9, 1200);
  animateValue("soil", prev.soil, s, 1200);

  prev = { temp:t, hum:h, mq135:m1, mq6:m6, mq9:m9, soil:s };
};
