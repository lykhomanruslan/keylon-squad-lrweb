$('.tabs-block .tab-link').on('click', function() {
	//const urlpar = new URLSearchParams(window.location.search);
	//const page = parseInt(urlpar.get("p"));

	var parentTabs = $(this).closest('.tabs-block');

	if (!$(this).hasClass('active1')) {

		parentTabs.find('.tab-link.active1, .tab-content.active1').removeClass('active1');

		var elemIndex = $(this).index();
		$(this).addClass('active1');
		parentTabs.find('.tab-content').eq(elemIndex).addClass('active1');
	  }


});

$('body').on('click', '.rules_category', function(e)
{
    $(".tn kostil").hide(), 
    $("#rule_"+$(this).data("id")).show(), 
    $(".tn kostil").removeClass("active-rule"), 
    $(this).addClass("active-rule");
});
function delay(callback, ms) 
{
    var timer = 0;
    return function() 
    {
        var context = this, args = arguments;
        clearTimeout(timer);
        timer = setTimeout(function () {
            callback.apply(context, args);
        }, ms || 0);
    };
}
$(function(){
    
//Живой поиск
$('.who').bind("change keyup input click", function() {
    if(this.value.length >= 2){
        $.ajax({
            type: 'post',
            url: "search.php", //Путь к обработчику
            dаta: {'referal':this.value},
            response: 'text',
            success: function(data){
                $(".search_result").html(data).fadeIn(); //Выводим полученые данные в списке
           }
       })
    }
})
    
$(".search_result").hover(function(){
    $(".who").blur(); //Убираем фокус с input
})
    
//При выборе результата поиска, прячем список и заносим выбранный результат в input
$(".search_result").on("click", "li", function(){
    s_user = $(this).text();
    //$(".who").val(s_user).attr('disabled', 'disabled'); //деактивируем input, если нужно
    $(".search_result").fadeOut();
})
})
