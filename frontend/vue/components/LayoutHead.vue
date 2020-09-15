<template>
    <div class="header">
        <div v-if="$isMobile()">
            <div v-if="!hideExternalTeaser" class="smn_spy" data-name="adfox_id_adfox_159186982042324838">
                <div id="adfox_159186982042324838"></div>
            </div>
            <div class="content_top">
                <div class="head" style="">
                    <div id="logo" style="">
                        <a href="/" target="_blank"><img src="/images/smn24.svg"/></a>
                    </div>
                    <div id="mobile_menu" @click="openMobileMenu">
                        <img height="44" :class="'openMobileMenu ' + (mobileMenuOpened ? 'hide' : 'show')" src="/images/menu-icon.svg" />
                        <img height="44" :class="'closeMobileMenu ' + (mobileMenuOpened ? 'show' : 'hide')" src="/images/menu-close-icon.svg" />
                    </div>
                    <ul class="top_ul ul_menu">
                        <li :class="'ittem li-' + index" v-for="(item, index) in category">
                            <a :href="item.url" target="_blank">
                                <span class="red_text">#</span>{{ item.name }}
                            </a>
                        </li>
                    </ul>
                    <ul class="top_ul ul_currency" v-if="exchange">
                        <li class="ittem li-1"><span class="red_text bold">USD</span> <span
                                id="usd">{{ exchange.usd }}</span></li>
                        <li class="ittem li-2"><span class="red_text bold">EUR</span> <span
                                id="eur">{{ exchange.eur }}</span></li>
                    </ul>
                    <span style="" class="date date-0">{{ currentDate }}</span>
                </div>
                <ul id="mobileMenuUl" :class="mobileMenuOpened ? 'show' : 'hide'">
                    <li :class="'ittem li-' + index" v-for="(item, index) in category">
                        <a :href="item.url" target="_blank">
                            <span>#</span>{{ item.name }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div v-else>
            <div v-if="!hideExternalTeaser" class="smn_spy" data-name="adfox_id_adfox_159186982042324838">
                <div id="adfox_159186982042324838"></div>
            </div>
            <div class="content_top">
                <div class="head">
                    <div id="logo">
                        <a href="/" target="_blank"><img src="/images/smn24.svg"/></a>
                    </div>
                    <ul class="top_ul ul_menu">
                        <li :class="'ittem li-' + index" v-for="(item, index) in category">
                            <a :href="item.url" target="_blank">
                                <span class="red_text">#</span>{{ item.name }}
                            </a>
                        </li>
                    </ul>
                    <ul class="top_ul ul_currency" v-if="exchange">
                        <li><img @click="modalShow" class="searchImg" src="/images/search.svg"/></li>
                        <li class="ittem li-1"><span class="red_text bold">USD</span> <span
                                id="usd">{{ exchange.usd }}</span></li>
                        <li class="ittem li-2"><span class="red_text bold">EUR</span> <span
                                id="eur">{{ exchange.eur }}</span></li>
                    </ul>
                    <span class="date date-0">{{ currentDate }}</span>
                </div>
            </div>
        </div>

        <modal class="searchModal"
               name="searchModal"
               width="50%"
               height="auto"
               :scrollable="false"
               :adaptive="false"
               :shiftY="0.1"
        >
            <search-modal></search-modal>
        </modal>

    </div>
</template>

<script>
    import Vue from 'vue';
    import {spy} from './mixins/spy';
    import {config} from './mixins/config';
    import VModal from 'vue-js-modal';
    import SearchModal from "./SearchModal";

    Vue.use(VModal);

    export default {
        name: "LayoutHead",
        components: {SearchModal},
        mixins: [spy, config],
        data() {
            return {
                category: [
                    {
                        'url': '/category/' + 1,
                        'name': 'ОБЩЕСТВО'
                    },
                    {
                        'url': '/category/' + 2,
                        'name': 'В МИРЕ'
                    },
                    {
                        'url': '/category/' + 3,
                        'name': 'ПОЛИТИКА'
                    },
                    {
                        'url': '/category/' + 4,
                        'name': 'ШОУ-БИЗНЕС'
                    },
                    {
                        'url': '/category/' + 5,
                        'name': 'ЗДОРОВЬЕ'
                    }
                ],
                exchange: null,
                currentDate: null,
                mobileMenuOpened: false
            }
        },
        methods: {
            urlDecode(str) {
                return decodeURIComponent((str + '').replace(/\+/g, '%20'));
            },
            modalShow() {
                this.$modal.show('searchModal');
            },
            modalHide() {
                this.$modal.hide('searchModal');
            },
            openMobileMenu() {
                this.mobileMenuOpened = !this.mobileMenuOpened;
            },
        },
        computed: {
            hideExternalTeaser: function () {
                return this.$store.state.hideExternalTeaser;
            }
        },
        mounted() {
            let vm = this;
            vm.exchange = JSON.parse(vm.urlDecode(vm.$root.exchange));
            vm.currentDate = vm.urlDecode(vm.$root.currentDate);


            let scriptAdfox_1591 = document.getElementById('adfox_159186982042324838');
            let scriptAdfox_1591Source = document.createElement('script');
            scriptAdfox_1591Source.innerHTML = 'window.Ya.adfoxCode.create({\n' +
                '    ownerId: 352224,\n' +
                '    containerId: \'adfox_159186982042324838\',\n' +
                '    params: {\n' +
                '        pp: \'g\',\n' +
                '        ps: \'ecvh\',\n' +
                '        p2: \'fqem\'\n' +
                '    }\n' +
                '}); ';
            if (scriptAdfox_1591) {
                scriptAdfox_1591.after(scriptAdfox_1591Source);
            }
        }
    }
</script>

<style>
    .searchImg {
        cursor: pointer;
    }

    /* front.css */
    html,
    body,
    div,
    span,
    applet,
    object,
    iframe,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    p,
    blockquote,
    pre,
    a,
    abbr,
    acronym,
    address,
    big,
    cite,
    code,
    del,
    dfn,
    em,
    img,
    ins,
    kbd,
    q,
    s,
    samp,
    small,
    strike,
    strong,
    sub,
    sup,
    tt,
    var,
    b,
    u,
    i,
    center,
    dl,
    dt,
    dd,
    ol,
    ul,
    li,
    fieldset,
    form,
    label,
    legend,
    table,
    caption,
    tbody,
    tfoot,
    thead,
    tr,
    th,
    td,
    article,
    aside,
    canvas,
    details,
    embed,
    figure,
    figcaption,
    footer,
    header,
    hgroup,
    menu,
    nav,
    output,
    ruby,
    section,
    summary,
    time,
    mark,
    audio,
    video {
        margin: 0;
        padding: 0;
        border: 0;
        font-size: 16px;
        line-height: 19px;
        font: inherit;
        vertical-align: baseline;
    }

    /* HTML5 display-role reset for older browsers */
    article,
    aside,
    details,
    figcaption,
    figure,
    footer,
    header,
    hgroup,
    menu,
    nav,
    section {
        display: block;
    }

    body {
        font-family: Roboto;
        font-style: normal;
        font-weight: normal;
        font-size: 16px;
        line-height: 19px;
        color: #000000;
    }

    img {
        max-width: 100%;
    }

    ol,
    ul {
        list-style: none;
    }

    blockquote,
    q {
        quotes: none;
    }

    blockquote:before,
    blockquote:after,
    q:before,
    q:after {
        content: '';
        content: none;
    }

    table {
        border-collapse: collapse;
        border-spacing: 0;
    }

    * {
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
    }

    .content {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-pack: justify;
        -ms-flex-pack: justify;
        justify-content: space-between;
        -webkit-box-align: start;
        -ms-flex-align: start;
        align-items: flex-start;
        width: 1200px;
        max-width: 100%;
        padding: 10px;
        margin: 0 auto;
    }


    .content_top {
        width: 100%;
        border: 1px solid #EBEBEB;
        -webkit-box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.07);
        box-shadow: 0px 1px 8px rgba(0, 0, 0, 0.07);
        margin-bottom: 35px;
    }

    .head {
        /*
        background: url(/images/logo.png);
        background-position: left center;
        background-size: auto 60px;
        background-repeat: no-repeat;
        */
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-pack: end;
        -ms-flex-pack: end;
        justify-content: flex-end;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        width: 1200px;
        max-width: 100%;
        padding: 0px;
        margin: 0 auto;
    }
    #logo img {
        width: 163px;
    }
    #mobile_menu { display: none;}
    #mobileMenuUl { display: none; }
    .openMobileMenu { display: none; }
    .closeMobileMenu { display: none; }

    .top_ul {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-pack: center;
        -ms-flex-pack: center;
        justify-content: center;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
    }

    .ul_currency {
        margin: 0px 0px 0px 60px;
        font-weight: bold;
        font-size: 14px;
        line-height: 16px;
        color: #4B4B4B;
    }

    .ul_menu {
        font-size: 14px;
        line-height: 16px;
        color: #4B4B4B;
        -webkit-box-flex: 1;
        -ms-flex-positive: 1;
        flex-grow: 1;
        padding-left: 50px;
    }

    .ul_menu li {
        margin: 0 10px;
    }

    .ul_menu a {
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        line-height: 16px;
        color: #4B4B4B;
    }

    .ul_currency span {
        font-weight: 500;
    }

    .ul_currency li {
        margin: 0px 10px;
    }

    .head .date {
        font-weight: bold;
        font-size: 14px;
        line-height: 16px;
        color: #4B4B4B;
    }

    .column_right_in, .column_left_in {
        position: relative;
    }

    .position_fixed {
        position: fixed;
    }

    .colum_left {
        width: 254px;
    }

    .colum_left .column_left_in {
        width: 254px;
    }

    .colum_right {
        width: 284px;
    }

    .colum_right .column_right_in {
        width: 284px;
    }

    #page-2 .colum_right {
        width: 400px;
    }

    #page-2 .colum_right .column_right_in {
        width: 400px;
    }

    .colum_center {
        width: calc(100% - 560px);
        padding: 0px 10px;
    }

    #page-2 .colum_center {
        width: calc(100% - 290px);
    }

    #page-4 .colum_center {
        width: 100%;
    }

    .cont_colum h2 {
        font-weight: bold;
        font-size: 20px;
        line-height: 23px;
        -webkit-text-decoration-line: underline;
        text-decoration-line: underline;
        text-transform: uppercase;
        color: #FF0101;
        margin-bottom: 20px;

    }

    .cont_colum {
        margin-bottom: 30px;
    }

    .ul_left_colum {
        counter-reset: li;
        list-style: none;
        padding: 0;
        text-shadow: 0 1px 0 rgba(255, 255, 255, .5);
    }

    .ul_left_colum a {
        position: relative;
        display: block;
        padding: 0px;
        padding-left: 25px;
        margin: 10px 0;
        font-size: 16px;
        line-height: 19px;
        color: #000000;
        text-decoration: none;
        min-height: 30px;
    }


    .ul_left_colum a:before {
        content: counter(li);
        counter-increment: li;
        position: absolute;
        left: -15px;
        top: 50%;
        margin-top: -15px;
        background: #FF5C5F;
        height: 31px;
        width: 31px;
        line-height: 2em;
        text-align: center;
        font-weight: bold;
        border-radius: 2em;
        -webkit-transition: all .3s ease-out;
        transition: all .3s ease-out;
        font-weight: 500;
        font-size: 16px;
        color: #FFFFFF;
    }

    .center_img {
        display: block;
        background-size: cover;
        background-position: center center;
        width: 100%;
        position: relative;
        margin-bottom: 20px;
    }

    #page-2 .item_2 .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: absolute;
    }

    #page-2 .item_2 .center_img {
        min-height: 200px;
    }

    #page-2 .item_3 .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: relative;
    }

    #page-2 .item_3 .center_img {
        min-height: 200px;
    }

    #page-4 .item_2 .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: absolute;
    }

    #page-4 .item_2 .center_img {
        min-height: 200px;
    }

    #page-4 .item_3 .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: relative;
    }

    #page-4 .item_3 .center_img {
        min-height: 200px;
    }

    .text_img {
        position: relative;
        z-index: 5;
        font-weight: bold;
        font-size: 25px;
        line-height: 29px;
        color: #FFFFFF;
        bottom: 10px;
        padding: 100px 15px 15px 15px;
    }

    .top_img_logo {
        display: block;
        margin: 0 auto;
        margin-bottom: 20px;
    }

    .top_img {
        display: block;
        width: 100%;
    }

    .colum {
    }

    .button_img {
        display: table;
        background: #FF0000;
        border-radius: 2px;
        font-weight: 500;
        font-size: 17px;
        line-height: 20px;
        color: #FFFFFF;
        padding: 10px;
        text-decoration: none;
    }

    .text_img_p {
        margin-bottom: 15px;
    }

    .center_img .mask {
        background-color: rgba(0, 0, 0, .3);
        height: 100%;
        position: absolute;
        width: 100%;
        top: 0;
        left: 0;
        z-index: 1;
    }

    .bold {
        font-weight: bold !important;
    }

    .red_text {
        color: red;
    }

    #page-2 .content .item_1 {
        width: 46%;
    }

    #page-2 .bottom_content .item_1 .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: absolute;
    }

    #page-2 .bottom_content .item_1 .center_img {
        min-height: 200px;
    }

    #page-2 .bottom_content .item_1 {
        width: 32%;
    }

    #page-2 .content .item_2 {
        width: 27%;
    }

    #page-2 .bottom_content .item_2 {
        width: 32%;
    }

    #page-2 .content .item_3 {
        width: 27%;
    }

    #page-2 .bottom_content .item_3 {
        width: 32%;
    }

    #page-2 .text_img_p span {
        display: inline;
        background-color: rgba(0, 0, 0, 0.5);
        -webkit-box-shadow: -10px 0 0 rgba(0, 0, 0, 0.5), 10px 0 0 rgba(0, 0, 0, 0.5);
        box-shadow: -10px 0 0 rgba(0, 0, 0, 0.5), 10px 0 0 rgba(0, 0, 0, 0.5);
        line-height: 1.30;
    }

    #page-2 .titl_cat {
        display: table;
        background-color: #FF0101;
        padding: 5px 10px;
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 400;
        line-height: 1.1;
    }

    #page-2 .text_img_p {
        padding-left: 10px;
        max-width: 85%;
    }

    #page-2 .text_img_p span.data {
        display: table;
        color: darkgray;
        font-weight: 300;
        font-size: 15px;
        margin-top: 3px;
    }

    #page-2 .item .title_item span.data {
        display: table;
        color: darkgray;
        font-weight: 300;
        font-size: 14px;
        margin-top: 10px;
        padding: 0px 20px;
    }

    #page-2 .item {
        margin: 0px 5px
    }

    #page-2 .item .title_item {
    }

    #page-2 .item .title_item h4 {
        font-weight: bold;
        padding: 0px 20px
    }

    #page-2 .item .title_item span {
    }

    #page-2 .colum_center {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
    }

    #page-2 .colum_center .item {
        width: calc(33% - 8px);
        margin-bottom: 50px;
    }

    #page-2 .colum_center .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: absolute;
    }

    #page-2 .center_img {
        min-height: 150px;
    }

    #page-2 .title_colum_center {
        width: 100%;

    }

    #page-2 h2.title_colum_center {
        position: relative;
        font-weight: bold;
        font-size: 20px;
        line-height: 23px;
        text-decoration: none;
        text-transform: uppercase;
        color: #000;
        margin-bottom: 20px;

    }

    #page-2 h2.title_colum_center:before {
        content: '';
        position: absolute;
        bottom: -1px;
        height: 1px;
        left: 0;
        right: 0;
        background: #1c1c1c;
        z-index: 4;
    }

    #page-2 .cont_colum h2 {
        color: #000;
        position: relative;
        text-decoration: none;
    }

    #page-2 .cont_colum h2:before {
        content: '';
        position: absolute;
        bottom: -1px;
        height: 1px;
        left: 0;
        right: 0;
        background: #1c1c1c;
        z-index: 4;
    }

    #page-2 .li_right_img {
        display: block;
        width: 90px
    }

    #page-2 .colum_cont .ul_right_colum li {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        border-top: 1px solid #ddd;
        margin-top: 10px;
        padding-top: 10px;
    }

    #page-2 .text_li_r {
        font-family: Roboto;
        font-style: normal;
        font-weight: normal;
        font-size: 16px;
        line-height: 19px;
        font-weight: bold;
        padding-left: 15px;
    }

    #page-2 .text_li_r span {
        display: block;
        font-size: 13px;
        line-height: 19px;
        color: red;
    }

    #page-4 .content .item_1 {
        width: 46%;
    }

    #page-4 .bottom_content .item_1 .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: absolute;
    }

    #page-4 .bottom_content .item_1 .center_img {
        min-height: 200px;
    }

    #page-4 .bottom_content .item_1 {
        width: 32%;
    }

    #page-4 .content .item_2 {
        width: 27%;
    }

    #page-4 .bottom_content .item_2 {
        width: 32%;
    }

    #page-4 .content .item_3 {
        width: 27%;
    }

    #page-4 .bottom_content .item_3 {
        width: 32%;
    }

    #page-4 .text_img_p span {
        display: inline;
        background-color: rgba(0, 0, 0, 0.5);
        -webkit-box-shadow: -10px 0 0 rgba(0, 0, 0, 0.5), 10px 0 0 rgba(0, 0, 0, 0.5);
        box-shadow: -10px 0 0 rgba(0, 0, 0, 0.5), 10px 0 0 rgba(0, 0, 0, 0.5);
        line-height: 1.30;
    }

    #page-4 .titl_cat {
        display: table;
        background-color: #FF0101;
        padding: 5px 10px;
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 400;
        line-height: 1.1;
    }

    #page-4 .text_img_p {
        padding-left: 10px;
        max-width: 85%;
    }

    #page-4 .text_img_p span.data {
        display: table;
        color: darkgray;
        font-weight: 300;
        font-size: 15px;
        margin-top: 3px;
    }

    #page-4 .item .title_item span.data {
        display: table;
        color: darkgray;
        font-weight: 300;
        font-size: 14px;
        margin-top: 10px;
        padding: 0px 20px;
    }

    #page-4 .item {
        margin: 0px 5px
    }

    #page-4 .item .title_item {
    }

    #page-4 .item .title_item h4 {
        font-weight: bold;
        padding: 0px 20px
    }

    #page-4 .item .title_item span {
    }

    #page-4 .colum_center {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
    }

    #page-4 .colum_center .item {
        width: calc(25% - 10px);
        margin-bottom: 50px;
    }

    #page-4 .colum_center .text_img {
        padding: 0px;
        bottom: 0px;
        left: 20px;
        position: absolute;
    }

    #page-4 .center_img {
        min-height: 150px;
    }

    #page-4 .title_colum_center {
        width: 100%;

    }

    #page-4 h2.title_colum_center {
        position: relative;
        font-weight: bold;
        font-size: 20px;
        line-height: 23px;
        text-decoration: none;
        text-transform: uppercase;
        color: #000;
        margin-bottom: 20px;

    }

    #page-4 h2.title_colum_center:before {
        content: '';
        position: absolute;
        bottom: -1px;
        height: 1px;
        left: 0;
        right: 0;
        background: #1c1c1c;
        z-index: 4;
    }

    #page-4 .cont_colum h2 {
        color: #000;
        position: relative;
        text-decoration: none;
    }

    #page-4 .cont_colum h2:before {
        content: '';
        position: absolute;
        bottom: -1px;
        height: 1px;
        left: 0;
        right: 0;
        background: #1c1c1c;
        z-index: 4;
    }

    #page-4 .li_right_img {
        display: block;
        width: 90px
    }

    #page-4 .colum_cont .ul_right_colum li {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        border-top: 1px solid #ddd;
        margin-top: 10px;
        padding-top: 10px;
    }

    #page-4 .text_li_r {
        font-family: Roboto;
        font-style: normal;
        font-weight: normal;
        font-size: 16px;
        line-height: 19px;
        font-weight: bold;
        padding-left: 15px;
    }

    #page-4 .text_li_r span {
        display: block;
        font-size: 13px;
        line-height: 19px;
        color: red;
    }

    #page-3 .colum_center .text_img {
        display: block;
        padding: 40px 10px;
        bottom: 0px;
        left: 20px;
        position: relative;
    }

    #page-3 .center_img .mask {
        background: url(/images/overlay.png), repeat;
        height: 100%;
        position: absolute;
        width: 100%;
        top: 0;
        left: 0;
        z-index: 1;
    }

    #page-3 h1 {
        color: #000;
        display: block;
        font-size: 30px;
        font-weight: 800;
        line-height: 110%;
        margin-bottom: 20px;
    }

    #page-3 .colum_cont p {
        color: #222;
        font-weight: 500;
        line-height: 140%;
        font-family: 'Merriweather', serif;
        margin-bottom: 25px
    }

    #page-3 .img_top {
        display: block;
        width: 100%;
    }

    #page-3 .itt {
        width: 48%;
    }

    #page-3 .mask_blyr {
        -webkit-filter: blur(5px);
        filter: blur(5px);
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .footer {
        display: block;
        padding: 20px;
        background-color: #111;
        color: #999;
    }

    .footer {
        display: block;
        padding: 20px;
        background-color: #111;
        color: #999;
    }

    /*
     * Media
     */
    @media screen and (max-width: 1250px) {
        .colum_right {
            width: 240px;
        }

        .colum_right .column_right_in {
            width: 240px;
        }

        .colum_left {
            width: 250px;
        }

        .colum_left .column_left_in {
            width: 250px;
        }

        .colum_center {
            width: calc(100% - 512px);
        }

        .ul_left_colum a:before {
            left: -5px;
        }

        .ul_left_colum a {
            padding-left: 35px;
        }

        .head .date {
            padding-right: 10px;
        }
    }
    #page-2 .bottom_content {
        flex-wrap: wrap !important;
    }

    @media screen and (max-width: 1050px) {
        .content {
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
        }

        .colum_right {
            width: 100%;
        }

        .colum_right .column_right_in {
            width: 100%;
        }

        .colum_center {
            width: calc(100% - 272px);
            padding: 0px;
        }

        .ul_currency {
            display: none;
        }

        .ul_menu {
            margin-right: 40px;
        }

        .text_img {
            font-size: 18px;
            line-height: 24px;
        }

        #page-2 .content .item_1 {
            width: 100%;
        }

        #page-2 .content .item_2 {
            width: 48%;
        }

        #page-2 .content .item_3 {
            width: 48%;
        }

        #page-2 .colum_center {
            width: 100%;
        }

        #page-2 .colum_right {
            width: 100%;
        }

        #page-2 .colum_right .column_right_in {
            width: 100%;
        }

        #page-2 .colum_cont .ul_right_colum {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            -ms-flex-pack: distribute;
            justify-content: space-around;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: top;
        }

        #page-2 .colum_cont .ul_right_colum li {
            width: 45%;
        }

        #page-2 .bottom_content .item_1 {
            width: 32%;
        }

        #page-2 .bottom_content .item_2 {
            width: 32%;
        }

        #page-2 .bottom_content .item_3 {
            width: 32%;
        }

        #page-4 .content .item_1 {
            width: 100%;
        }

        #page-4 .content .item_2 {
            width: 48%;
        }

        #page-4 .content .item_3 {
            width: 48%;
        }

        #page-4 .colum_center {
            width: 100%;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
        }

        #page-4 .colum_right {
            width: 100%;
        }

        #page-4 .colum_right .column_right_in {
            width: 100%;
        }

        #page-4 .colum_cont .ul_right_colum {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            -ms-flex-pack: distribute;
            justify-content: space-around;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: top;
        }

        #page-4 .colum_cont .ul_right_colum li {
            width: 45%;
        }

        #page-4 .bottom_content .item_1 {
            width: 32%;
        }

        #page-4 .bottom_content .item_2 {
            width: 32%;
        }

        #page-4 .bottom_content .item_3 {
            width: 32%;
        }

        #page-4 .colum_center .item {
            width: calc(33% - 8px);
        }
    }

    @media screen and (max-width: 768px) {
        .colum_right {
            width: 100%;
            -webkit-box-ordinal-group: 3;
            -ms-flex-order: 2;
            order: 2;
        }

        .colum_right .column_right_in {
            width: 100%;
        }

        .colum_left {
            width: 100%;
            -webkit-box-ordinal-group: 2;
            -ms-flex-order: 1;
            order: 1;
        }

        .colum_left .column_left_in {
            width: 100%;
        }

        .colum_center {
            width: 100%;
            -webkit-box-ordinal-group: 1;
            -ms-flex-order: 0;
            order: 0;
        }

        .ul_menu,
        .head .date {
            display: none;
        }

        .head {
            background-position: center;
            height: 60px;
            justify-content: space-between;
        }

        .head #logo{
            padding-left: 5px;
        }
        .head #logo img {
            width: 163px; margin-top: 6px;
        }
        #mobile_menu {
            padding-right: 20px;
            display: block;
            cursor: pointer;
        }
        .openMobileMenu { display: block; }
        .show { display: block !important;}
        .hide { display: none !important;}
        #mobileMenuUl {
            position: absolute;
            display: none;
            width: 100%;
            padding: 10px;
            background-color: #e64c22;
            z-index: 2;
        }
        #mobileMenuUl li {
            font-size: 20px;
            line-height: 20px;
            text-transform: uppercase;
            text-align: center;
            font-weight: 700;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        #mobileMenuUl li span{
            color: #fff !important;
        }
        #mobileMenuUl li a{
            color: #fff;
        }


        .number_block,
        .top_img_logo {
            display: none;
        }

        .content {
            width: 400px;
            max-width: 100%;
        }

        .cont_colum h2 {
            font-size: 19px;
            line-height: 22px;
            letter-spacing: -0.025em;
            -webkit-text-decoration-line: underline;
            text-decoration-line: underline;
            text-transform: uppercase;
        }

        .content_top {
            margin-bottom: 12px;
        }

        #page-2 .content .item_1 {
            width: 100%;
        }

        #page-2 .content .item_2 {
            width: 100%;
        }

        #page-2 .content .item_3 {
            width: 100%;
        }

        #page-2 .colum_center .item {
            width: 100%;
        }

        #page-2 .colum_cont .ul_right_colum li {
            width: 100%;
        }

        #page-4 .content .item_1 {
            width: 100%;
        }

        #page-4 .content .item_2 {
            width: 100%;
        }

        #page-4 .content .item_3 {
            width: 100%;
        }

        #page-4 .colum_center .item {
            width: 100%;
        }

        #page-4 .colum_cont .ul_right_colum li {
            width: 100%;
        }

        body {
            padding-top: 70px;
        }
        .content_top {
            top: 0px;
            position: fixed;
            z-index: 999;
            background: #fff;
        }

    }

    /*
     * Fonts
     */

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin Italic'), local('Roboto-ThinItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOiCnqEu92Fr1Mu51QrEz0dL_nz.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin Italic'), local('Roboto-ThinItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOiCnqEu92Fr1Mu51QrEzQdL_nz.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin Italic'), local('Roboto-ThinItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOiCnqEu92Fr1Mu51QrEzwdL_nz.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin Italic'), local('Roboto-ThinItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOiCnqEu92Fr1Mu51QrEzMdL_nz.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin Italic'), local('Roboto-ThinItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOiCnqEu92Fr1Mu51QrEz8dL_nz.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin Italic'), local('Roboto-ThinItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOiCnqEu92Fr1Mu51QrEz4dL_nz.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin Italic'), local('Roboto-ThinItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOiCnqEu92Fr1Mu51QrEzAdLw.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light Italic'), local('Roboto-LightItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TjASc3CsTKlA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light Italic'), local('Roboto-LightItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TjASc-CsTKlA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light Italic'), local('Roboto-LightItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TjASc2CsTKlA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light Italic'), local('Roboto-LightItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TjASc5CsTKlA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light Italic'), local('Roboto-LightItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TjASc1CsTKlA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light Italic'), local('Roboto-LightItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TjASc0CsTKlA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light Italic'), local('Roboto-LightItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TjASc6CsQ.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto Italic'), local('Roboto-Italic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1Mu51xFIzIFKw.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto Italic'), local('Roboto-Italic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1Mu51xMIzIFKw.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto Italic'), local('Roboto-Italic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1Mu51xEIzIFKw.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto Italic'), local('Roboto-Italic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1Mu51xLIzIFKw.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto Italic'), local('Roboto-Italic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1Mu51xHIzIFKw.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto Italic'), local('Roboto-Italic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1Mu51xGIzIFKw.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto Italic'), local('Roboto-Italic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1Mu51xIIzI.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium Italic'), local('Roboto-MediumItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51S7ACc3CsTKlA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium Italic'), local('Roboto-MediumItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51S7ACc-CsTKlA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium Italic'), local('Roboto-MediumItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51S7ACc2CsTKlA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium Italic'), local('Roboto-MediumItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51S7ACc5CsTKlA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium Italic'), local('Roboto-MediumItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51S7ACc1CsTKlA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium Italic'), local('Roboto-MediumItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51S7ACc0CsTKlA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium Italic'), local('Roboto-MediumItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51S7ACc6CsQ.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold Italic'), local('Roboto-BoldItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TzBic3CsTKlA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold Italic'), local('Roboto-BoldItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TzBic-CsTKlA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold Italic'), local('Roboto-BoldItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TzBic2CsTKlA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold Italic'), local('Roboto-BoldItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TzBic5CsTKlA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold Italic'), local('Roboto-BoldItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TzBic1CsTKlA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold Italic'), local('Roboto-BoldItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TzBic0CsTKlA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold Italic'), local('Roboto-BoldItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TzBic6CsQ.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black Italic'), local('Roboto-BlackItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TLBCc3CsTKlA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black Italic'), local('Roboto-BlackItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TLBCc-CsTKlA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black Italic'), local('Roboto-BlackItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TLBCc2CsTKlA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black Italic'), local('Roboto-BlackItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TLBCc5CsTKlA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black Italic'), local('Roboto-BlackItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TLBCc1CsTKlA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black Italic'), local('Roboto-BlackItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TLBCc0CsTKlA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: italic;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black Italic'), local('Roboto-BlackItalic'), url(https://fonts.gstatic.com/s/roboto/v20/KFOjCnqEu92Fr1Mu51TLBCc6CsQ.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin'), local('Roboto-Thin'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1MmgVxFIzIFKw.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin'), local('Roboto-Thin'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1MmgVxMIzIFKw.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin'), local('Roboto-Thin'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1MmgVxEIzIFKw.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin'), local('Roboto-Thin'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1MmgVxLIzIFKw.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin'), local('Roboto-Thin'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1MmgVxHIzIFKw.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin'), local('Roboto-Thin'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1MmgVxGIzIFKw.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 100;
        font-display: swap;
        src: local('Roboto Thin'), local('Roboto-Thin'), url(https://fonts.gstatic.com/s/roboto/v20/KFOkCnqEu92Fr1MmgVxIIzI.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light'), local('Roboto-Light'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmSU5fCRc4EsA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light'), local('Roboto-Light'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmSU5fABc4EsA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light'), local('Roboto-Light'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmSU5fCBc4EsA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light'), local('Roboto-Light'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmSU5fBxc4EsA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light'), local('Roboto-Light'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmSU5fCxc4EsA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light'), local('Roboto-Light'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmSU5fChc4EsA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 300;
        font-display: swap;
        src: local('Roboto Light'), local('Roboto-Light'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmSU5fBBc4.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto'), local('Roboto-Regular'), url(https://fonts.gstatic.com/s/roboto/v20/KFOmCnqEu92Fr1Mu72xKOzY.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto'), local('Roboto-Regular'), url(https://fonts.gstatic.com/s/roboto/v20/KFOmCnqEu92Fr1Mu5mxKOzY.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto'), local('Roboto-Regular'), url(https://fonts.gstatic.com/s/roboto/v20/KFOmCnqEu92Fr1Mu7mxKOzY.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto'), local('Roboto-Regular'), url(https://fonts.gstatic.com/s/roboto/v20/KFOmCnqEu92Fr1Mu4WxKOzY.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto'), local('Roboto-Regular'), url(https://fonts.gstatic.com/s/roboto/v20/KFOmCnqEu92Fr1Mu7WxKOzY.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto'), local('Roboto-Regular'), url(https://fonts.gstatic.com/s/roboto/v20/KFOmCnqEu92Fr1Mu7GxKOzY.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Roboto'), local('Roboto-Regular'), url(https://fonts.gstatic.com/s/roboto/v20/KFOmCnqEu92Fr1Mu4mxK.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium'), local('Roboto-Medium'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmEU9fCRc4EsA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium'), local('Roboto-Medium'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmEU9fABc4EsA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium'), local('Roboto-Medium'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmEU9fCBc4EsA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium'), local('Roboto-Medium'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmEU9fBxc4EsA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium'), local('Roboto-Medium'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmEU9fCxc4EsA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium'), local('Roboto-Medium'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmEU9fChc4EsA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Roboto Medium'), local('Roboto-Medium'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmEU9fBBc4.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold'), local('Roboto-Bold'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmWUlfCRc4EsA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold'), local('Roboto-Bold'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmWUlfABc4EsA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold'), local('Roboto-Bold'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmWUlfCBc4EsA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold'), local('Roboto-Bold'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmWUlfBxc4EsA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold'), local('Roboto-Bold'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmWUlfCxc4EsA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold'), local('Roboto-Bold'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmWUlfChc4EsA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Roboto Bold'), local('Roboto-Bold'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmWUlfBBc4.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* cyrillic-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black'), local('Roboto-Black'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmYUtfCRc4EsA.woff2) format('woff2');
        unicode-range: U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
    }

    /* cyrillic */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black'), local('Roboto-Black'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmYUtfABc4EsA.woff2) format('woff2');
        unicode-range: U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
    }

    /* greek-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black'), local('Roboto-Black'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmYUtfCBc4EsA.woff2) format('woff2');
        unicode-range: U+1F00-1FFF;
    }

    /* greek */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black'), local('Roboto-Black'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmYUtfBxc4EsA.woff2) format('woff2');
        unicode-range: U+0370-03FF;
    }

    /* vietnamese */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black'), local('Roboto-Black'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmYUtfCxc4EsA.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    /* latin-ext */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black'), local('Roboto-Black'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmYUtfChc4EsA.woff2) format('woff2');
        unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
    }

    /* latin */
    @font-face {
        font-family: 'Roboto';
        font-style: normal;
        font-weight: 900;
        font-display: swap;
        src: local('Roboto Black'), local('Roboto-Black'), url(https://fonts.gstatic.com/s/roboto/v20/KFOlCnqEu92Fr1MmYUtfBBc4.woff2) format('woff2');
        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
    }

    /* custom */
    .ul_menu a:hover {
        color: red;
    }

    .teaserInText {
        border: 2px dashed #FF4742;
        margin-top: 8px;
        margin-bottom: 8px;
    }

    .teaserInText a {
        display: flex;
        color: black;
        line-height: 16px;
    }

    .teaserInText a:hover {
        color: rgb(0, 123, 255);
    }

    .teaserInText .image {
        height: 75px;
        width: 100px;
        overflow: hidden;
        padding: 0px;
    }

    .teaserInText p {
        flex: 1 0;
        padding: 5px 5px 0px 5px;
    }

    .teaserInText .image img {
    }
</style>