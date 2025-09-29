<template>
    <div class = "speed-reading">
    	<div class="container">
            <div class="header">
                <h1>📖 Simple Speed Reader</h1>
                <p>Focus & Flow - One Word at a Time</p>
            </div>
            
            <div class="content">
                <div class="feature-highlight">
                    <h4>🎯 Pure Focus Training</h4>
                    <p>Master the art of speed reading with single-word RSVP. Perfect for beginners building concentration and reading rhythm.</p>
                </div>

                <div class="text-input-section">
                    <h3>📝 Enter Your Text</h3>
                    <!--<textarea id="textInput" placeholder="Paste your article, book excerpt, or any text you want to speed read..."></textarea>-->
                    <n-input
    			      v-model:value="articleVal"
    			      type="textarea"
                      :rows = "5"
    			      placeholder="Paste your article, book excerpt, or any text you want to speed read..."
    			    />
                    
                    <div class="sample-buttons">
                    	<n-button @click = "loadSample('short')">📄 Quick Practice</n-button>
                    	<n-button @click = "loadSample('medium')">📃 Article Length</n-button>
                    	<n-button @click = "loadSample('long')">📜 Chapter Length</n-button>
                    	<n-button @click = "clearText()">🗑️ Clear</n-button>
                    </div>
                </div>

                <div class="reading-display">
                    <div class="reading-word placeholder-text" :class="{ 'placeholder-text': isPlaceholder }">{{ readingWord }}</div>
                </div>

                <div class="controls">
                    <n-button type="primary" size="large" round  @click = "startReading()">▶️ Start</n-button>
                    <n-button type="warning" size="large" round  @click = "pauseReading()">⏸️ Pause</n-button>
                    <n-button type="error" size="large" round  @click = "stopReading()">⏹️ Reset</n-button>
                </div>

                <div class="speed-control">
                    <label for="speedSlider">⚡ Reading Speed:</label>
                    <n-space vertical>
                        <n-slider v-model:value="currentSpeed" :step="25" :min="100" :max="800" />
                    </n-space>
                    <!--<input type="range" id="speedSlider" min="100" max="800" value="250" step="25">-->
                    <span id="speedValue">{{ currentSpeed }} WPM</span>
                </div>

                <div class="progress-section">
                     <n-progress
                      type="line"
                      :percentage="progressPercent"
                      :show-indicator="false"
                    />
                    <!--<div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>-->
                    <div class="progress-text">Ready to start your focused reading session</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { NButton, NInput, NProgress, NSpace, NSlider } from 'naive-ui'

export default {
    props: {
    },
    data(){
    	let samples = {
            short: "Speed reading trains your brain to process information faster. Focus on each word as it appears. Don't worry about comprehension at first. Your brain will adapt naturally to this new reading rhythm.",
            
            medium: "Speed reading is a valuable skill that can transform how you consume information. By training your eyes to focus on individual words in rapid succession, you develop better concentration and reading flow. Many successful students and professionals use this technique to process large amounts of text efficiently. The key is consistent practice and gradually increasing your reading speed while maintaining focus.",
            
            long: "Speed reading revolutionizes how we interact with written content in our information-rich world. This technique, known as Rapid Serial Visual Presentation or RSVP, presents words individually at a fixed location, eliminating the need for eye movements across lines of text. Research shows that traditional reading involves numerous eye movements and regressions that slow down comprehension. By focusing on single words presented sequentially, readers can achieve significantly higher reading speeds while often improving focus and retention. Professional speed readers regularly achieve speeds of 500-1000 words per minute using these methods. The technique is particularly effective for non-fiction content, research papers, news articles, and educational materials where quick information processing is essential."
        };
    	return{
    		articleVal : '',
    		words 	: [],
    		currentWordIndex 		: 0,
    		isReading 	: false,
    		readingInterval	: null,
            currentSpeed : 200,
            samplesText : samples,
            readingWord : 'Ready to focus? Enter text and click Play',
            isPlaceholder : true,
            progressPercent: 0,

    	}
    },
    components: { NButton, NInput, NProgress, NSpace, NSlider },
    wartch: {
        currentSpeed : function(val){     
            
            if (this.isReading) {
                this.pauseReading();
                this.startReading();
            }
        },
    },
    methods:{
    	loadSample(type) {
    		let sample = this.samplesText[type]
    		this.articleVal = sample
            
            // Show preview of first word
            const firstWord = sample.split(/\s+/)[0];
            this.readingWord = firstWord;
            this.isPlaceholder = false
        },
        clearText() {
    		this.articleVal = ''

            this.stopReading();
            this.readingWord = 'Ready to focus? Enter text and click Play';
            this.isPlaceholder = true
        },
        prepareText() {
        	let readText = this.articleVal
            const text = readText.trim();
            if (!text) {
                alert('Please enter some text first!');
                return false;
            }
            
            this.words = text.split(/\s+/).filter(word => word.length > 0);
            //this.currentWordIndex = 0;
            this.updateProgress();
            return true;
        },
        startReading() {
            let vim = this
            if (!this.prepareText()) return;
            if (this.readingInterval) return
            
            if (this.currentWordIndex >= this.words.length) {
                this.currentWordIndex = 0;
            }
            
            this.isReading = true;
            this.displayCurrentWord();
            
            const interval = 60000 / this.currentSpeed; // Convert WPM to milliseconds
            this.readingInterval = setInterval(() => {
                vim.currentWordIndex++;
                if (vim.currentWordIndex >= vim.words.length) {
                    this.stopReading();
                    return;
                }
                vim.displayCurrentWord();
                vim.updateProgress();
            }, interval);
        },
        pauseReading() {
            this.isReading = false;
            if (this.readingInterval) {
                clearInterval(this.readingInterval);
                this.readingInterval = null;
            }
        },
        stopReading() {
            this.pauseReading();
            this.currentWordIndex = 0;
            document.querySelector('.reading-word').textContent = 'Click Start to begin reading';
            document.querySelector('.reading-word').classList.add('placeholder-text');
            this.updateProgress();
        },
        displayCurrentWord() {
            const wordElement = document.querySelector('.reading-word');
            /*wordElement.textContent = this.words[currentWordIndex];
            wordElement.classList.remove('placeholder-text');*/

            this.readingWord = this.words[this.currentWordIndex];
            this.isPlaceholder = false
            
            // Enhanced animation for single word focus
            wordElement.style.transform = 'scale(1.1)';
            wordElement.style.color = '#2c3e50';
            setTimeout(() => {
                wordElement.style.transform = 'scale(1)';
                wordElement.style.color = '#333';
            }, 150);
        },
        updateProgress() {
            const progressText = document.querySelector('.progress-text');
            
            if (this.words.length === 0) {
                progressText.textContent = 'Ready to start your focused reading session';
                this.progressPercent = 0
                return;
            }
            
            const progress = (this.currentWordIndex / this.words.length) * 100;
            this.progressPercent = progress
            
            if (this.currentWordIndex >= this.words.length) {
                progressText.textContent = 'Reading complete! 🎉 Great focus!';
            } else {
                progressText.textContent = `Word ${this.currentWordIndex + 1} of ${this.words.length} • ${Math.round(progress)}% complete`;
            }
        }
    }

}
</script>