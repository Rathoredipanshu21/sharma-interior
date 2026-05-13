<style>
    :root {
        --whatsapp-green: #25D366;
        --glow-color: rgba(37, 211, 102, 0.5);
    }

    .wa-float-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 15px;
    }

    /* Glowing Effect Animation */
    @keyframes wa-glow {
        0% { box-shadow: 0 0 0 0 var(--glow-color); }
        70% { box-shadow: 0 0 0 20px rgba(37, 211, 102, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }

    .wa-button {
        width: 65px;
        height: 65px;
        background-color: var(--whatsapp-green);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        box-shadow: 2px 5px 15px rgba(0,0,0,0.2);
        text-decoration: none;
        transition: all 0.3s ease-in-out;
        animation: wa-glow 2s infinite;
        position: relative;
    }

    .wa-button:hover {
        transform: scale(1.1);
        color: #fff;
        background-color: #20ba5a;
    }

    /* Tooltip Message */
    .wa-tooltip {
        background: #fff;
        color: #333;
        padding: 8px 15px;
        border-radius: 8px;
        font-family: 'Montserrat', sans-serif;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        opacity: 0;
        visibility: hidden;
        transform: translateX(20px);
        transition: all 0.3s ease;
        border-right: 4px solid var(--whatsapp-green);
    }

    .wa-float-container:hover .wa-tooltip {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .wa-float-container {
            bottom: 20px;
            right: 20px;
        }
        .wa-button {
            width: 55px;
            height: 55px;
            font-size: 26px;
        }
        .wa-tooltip {
            display: none; /* Hide tooltip on small mobile screens to save space */
        }
    }
</style>

<div class="wa-float-container">
    <div class="wa-tooltip">Chat with us!</div>
    <a href="https://wa.me/917277062522?text=Hi, I would like to enquire about your services." 
       class="wa-button" 
       target="_blank" 
       title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">