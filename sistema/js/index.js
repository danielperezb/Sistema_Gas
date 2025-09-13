var token = '';
var tokenStorage = '';
var app = {    
    initialize: function() {
        this.bindEvents();
    },

    bindEvents: function() {
        document.addEventListener('deviceready', this.onDeviceReady, false);
    },

    onDeviceReady: function() {                
        const push = PushNotification.init({
            android: {
                icon:'icon',
                iconColor:'#1b7e04'
            }
        });        
        push.on('registration', (data) => {            
            token = data.registrationId; 
            console.log(token);            
        });
        
        push.on('notification', function (data) {           
            var data ='id='+data.additionalData.id; 
            console.log(data);          
        });
    }
};
