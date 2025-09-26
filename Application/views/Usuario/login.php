    <main class="main-content">
        <div class="container-center">
            
            <div class="profile-card">
                <div class="profile-avatar">
                    <i class="fa-solid fa-user-circle avatar-icon"></i>
                </div>
                
                <form class="registration-form">
                    <div class="input-group">
                        <label for="nome">Nome do Usuário</label>
                        <input type="text" id="nome" name="nome" placeholder="Seu nome" required>
                    </div>
                    <div class="input-group">
                        <div class="mb-3">
                        <label for="turma">Turma</label>
                        <select class="form-control" id="turma" name="turma" required>
                        <option value="">Selecione a turma</option>
                        <option value="1° Sistemas">1° Sistemas</option>
                        <option value="1° Eletrônica">1° Eletrônica</option>
                        <option value="1° Logística">1° Logística</option>
                        <option value="1° Propedêutica">1° Propedêutica</option>
                        <option value="2° Sistemas">2° Sistemas</option>
                        <option value="2° Eletrônica">2° Eletrônica</option>
                        <option value="2° Logística">2° Logística</option>
                        <option value="2° Propedêutica">2° Propedêutica</option>
                        <option value="3° Sistemas">3° Sistemas</option>
                        <option value="3° Eletrônica">3° Eletrônica</option>
                        <option value="3° Logística">3° Logística</option>
                        <option value="3° Propedêutica">3° Propedêutica</option>
                        <option value="9° ano">9° ano</option>
                        <option value="Visitante">Visitante</option>
                        </select>
                         </div>
                    </div>
                    <div class="input-group">
                        <label for="senha">Senha</label>
                        <input type="text" id="senha" name="senha" placeholder="Sua senha" required>
                    </div>
                    
                    <a type="submit" class="btn btn-save" href="/sorteio" style="text-decoration: none;">
                        <i class="fa-solid fa-check"></i>
                        SALVAR E JOGAR
                    </a>
                </form>

            </div>

        </div>
    </main>
