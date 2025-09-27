<div style="background-color:black;border-radius:10px;">
    <pre class="ascii-gradient">
 ______     __  __     ______     ______     __  __    
/\  ___\   /\ \_\ \   /\  ___\   /\  == \   /\ \/ /    
\ \___  \  \ \  __ \  \ \  __\   \ \  __<   \ \  _"-.  
 \/\_____\  \ \_\ \_\  \ \_____\  \ \_\ \_\  \ \_\ \_\ 
  \/_____/   \/_/\/_/   \/_____/   \/_/ /_/   \/_/\/_/ 
</pre><p class="tips-gradient" id="tips"></p>
    <pre>
    </pre>

</div>
<style>
    .ascii-gradient {
        font-family: monospace;
        font-size: 20px;
        white-space: pre;
        text-align: center;

        /* Animated gradient background */
        background: linear-gradient(to right,
                #ff0080,
                #00ffff,
                #ff0080);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;

        /* Glow effect */
        text-shadow:
            0 0 10px rgba(255, 0, 128, 0.6),
            0 0 20px rgba(0, 255, 255, 0.4);

        /* Animate both gradient & glow pulse */
        animation: gradientShift 3s linear infinite,
            glowPulse 2s ease-in-out infinite alternate;
    }
    .tips-gradient {
        font-family: monospace;
        font-size: 20px;
        white-space: pre;
        text-align: center;

        /* Animated gradient background */
        background: linear-gradient(to right,
                #ff0080,
                #00ffff,
                #ff0080);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        /* Animate both gradient & glow pulse */
        animation: gradientShift 3s linear infinite,;
    }

    @keyframes gradientShift {
        to {
            background-position: 200% center;
        }
    }

    @keyframes glowPulse {
        from {
            text-shadow:
                0 0 5px rgba(255, 0, 128, 0.5),
                0 0 10px rgba(0, 255, 255, 0.3);
        }

        to {
            text-shadow:
                0 0 20px rgba(255, 0, 128, 1),
                0 0 40px rgba(0, 255, 255, 0.8);
        }
    }

    .ascii-container {
        background-color: #000;
        padding: 20px;
        display: inline-block;
        border-radius: 10px;
    }
</style>

<script>
    const tips = [
  "Pro tip: Pressing F5 makes the page feel refreshed.",
  "Remember: Water is wet. Stay hydrated anyway.",
  "Hot take: Console.log() solves 90% of your bugs.",
  "Fun fact: Debugging is just being the detective of your own crime.",
  "Tip: If it works, don't touch it... unless you want adventure.",
  "Wisdom: Restarting fixes more problems than therapy.",
  "Loading faster if you stare at the screen really hard.",
  "Pressing Alt+F4 will boost your FPS. (Just kidding, don’t!)",
  "Reminder: CSS is just black magic with good PR.",
  "Tip: Always commit before breaking production.",
  "Pro gamer move: Comment your code so future-you doesn’t cry.",
  "Survival tip: Semicolons are optional... until they aren’t.",
  "Remember: Infinite loops are just while(true) parties.",
  "Optimization tip: Delete your code, zero bugs guaranteed.",
  "Fun fact: Stack Overflow is your second brain.",
  "Pro tip: Naming variables 'thing' is not best practice... probably.",
  "Pro tip: Dark mode saves battery AND your soul.",
  "Remember: Git push --force is like skydiving without a parachute.",
  "Tip: Refreshing your browser doesn’t refresh your life.",
  "Wisdom: A watched build never finishes.",
  "Debug tip: Rubber ducks are the cheapest therapists.",
  "Fun fact: Tabs and spaces can be friends... if you let them.",
  "Pro tip: Ctrl+C, Ctrl+V — the most used design pattern.",
  "Life advice: Don't deploy on Friday... or Monday... or ever.",
  "Remember: TODO comments multiply when left unattended."
];

const tipElement = document.getElementById("tips");
let lastTip = null;

function updateTip() {
    let randomIndex;
    do {
        randomIndex = Math.floor(Math.random() * tips.length);
    } while (randomIndex === lastTip); // avoid showing the same tip twice in a row

    lastTip = randomIndex;
    tipElement.textContent = tips[randomIndex];
}

updateTip();
setInterval(updateTip, 5000);
</script>
