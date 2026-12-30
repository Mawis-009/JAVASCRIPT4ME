#include <stdio.h>
#include <math.h>
#include <stdlib.h>

#define f(x) (pow(x, 3) - 2 * x - 5)
#define E 0.001

int main() {
    float x3, x1, x2, f1, f2;
    
    printf("Enter initial guess values: ");
    scanf("%f %f", &x1, &x2);
    
lbl1:
    f1 = f(x1);
    f2 = f(x2);
    
    x3 = x2 - (f2 * (x2 - x1) / (f2 - f1));
    
    if (fabs((x3 - x2) / x3) <= E) {
        printf("The required root is: %f\n", x3);
        exit(0);
    } 
    else {
        x1 = x2;
        x2 = x3;
        goto lbl1;
    }
    
    return 0;
}

