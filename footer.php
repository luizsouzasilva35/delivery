<footer class="bg-tema text-white text-center py-4 mt-auto shadow-top">
    <div class="container">
        
        <h5 class="mb-2 fw-bold"><?php echo NOME_LOJA; ?></h5>
        
        <small class="d-block mb-3" style="opacity: 0.9;">
            <?php echo isset($loja['rodape']) ? nl2br($loja['rodape']) : 'Todos os direitos reservados.'; ?>
        </small>

        <div>
            <a href="https://wa.me/<?php echo WHATSAPP_LOJA; ?>" target="_blank" class="btn btn-sm btn-outline-light fw-bold">
                <span class="me-1">💬</span> Fale Conosco
            </a>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>