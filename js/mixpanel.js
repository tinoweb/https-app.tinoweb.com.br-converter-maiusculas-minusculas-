// Mixpanel stub local para ambiente de desenvolvimento
(function(){
  if (typeof window.mixpanel === 'undefined') {
    window.mixpanel = {
      init: function(){ console.log('[mixpanel] init (stub)'); },
      track: function(evt, props){ console.log('[mixpanel] track (stub):', evt, props||{}); }
    };
  }
})();
