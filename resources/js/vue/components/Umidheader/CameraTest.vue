<template>
    <div>
        hello i appeared.


        <div ref="resultx" id="results">Your captured image will appear here...</div>
	
	<h1>WebcamJS Test Page</h1>
	<h3>Demonstrates simple 320x240 capture &amp; display</h3>
	
	<div id="my_camera"></div>
    
    <form>
		<input type=button value="Take Snapshot" @click="take_snapshot()">
	</form>

    </div>
</template>

<script>
import Webcam from 'webcamjs'

export default {
    
    mounted() {
        this.initializeObjectx();
    },

    methods: {

        initializeObjectx(){
            Webcam.set({
                width: 320,
                height: 240,
                image_format: 'jpeg',
                jpeg_quality: 90
            });

            Webcam.attach('#my_camera');
        },

        take_snapshot(){
            Webcam.snap((data_uri)=>{
                    this.$refs.resultx.innerHTML = '<img src="'+data_uri+'"/>'
            })
        }

    }
}
</script>

